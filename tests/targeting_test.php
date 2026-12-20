<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle. If not, see <https://www.gnu.org/licenses/>.

namespace tool_profilepolicy;

use PHPUnit\Framework\Attributes\DataProvider;
use tool_profilepolicy\test\helper;

/**
 * Portable regression coverage for profile assignment and permanent rule references.
 *
 * @package tool_profilepolicy
 * @copyright 2026 Andreas Giesen
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class targeting_test extends \advanced_testcase {
    /** @return array Checkbox cases including absent and explicitly empty values. */
    public static function checkbox_provider(): array {
        return [
            'default checked, absent, checked rule' => ['1', null, '1', true],
            'default unchecked, absent, checked rule' => ['0', null, '1', false],
            'default checked, absent, unchecked rule' => ['1', null, '0', false],
            'default unchecked, absent, unchecked rule' => ['0', null, '0', true],
            'explicit empty overrides checked default' => ['1', '', '0', true],
            'explicit empty does not count as checked' => ['1', '', '1', false],
            'explicit zero overrides checked default' => ['1', '0', '0', true],
            'explicit one overrides unchecked default' => ['0', '1', '1', true],
        ];
    }

    /**
     * The browser guard and the report SQL must select the same users.
     *
     * @param string $default Field default
     * @param string|null $stored Explicit value or absent row
     * @param string $wanted Required checkbox state
     * @param bool $matches Expected assignment
     */
    #[DataProvider('checkbox_provider')]
    public function test_checkbox_assignment_matches_report_sql(
        string $default,
        ?string $stored,
        string $wanted,
        bool $matches,
    ): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $field = $this->getDataGenerator()->create_custom_profile_field([
            'shortname' => 'policycheckbox', 'name' => 'Policy checkbox', 'datatype' => 'checkbox',
            'locked' => 1, 'signup' => 0, 'defaultdata' => $default,
        ]);
        $rule = rules::save((object)[
            'name' => 'Checkbox users', 'field' => $field->shortname, 'mode' => 'equals', 'value' => $wanted,
        ]);
        $user = $this->getDataGenerator()->create_user();
        $DB->delete_records('user_info_data', ['userid' => $user->id, 'fieldid' => $field->id]);
        if ($stored !== null) {
            $DB->insert_record('user_info_data', (object)[
                'userid' => $user->id, 'fieldid' => $field->id, 'data' => $stored, 'dataformat' => 0,
            ]);
        }
        $this->assertSame($matches, in_array($rule, targeting::groups($user->id), true));
        [$where, $params] = targeting::sql_for_group($rule, 'u', 'checkboxcase');
        $selected = $DB->record_exists_sql("SELECT u.id FROM {user} u WHERE u.id = :caseuser AND ($where)",
            $params + ['caseuser' => $user->id]);
        $this->assertSame($matches, $selected);
    }

    /** Common policies and all matching rule policies form a union, with genuine history preserved. */
    public function test_profile_changes_preserve_acceptance_evidence(): void {
        global $DB, $CFG;
        $this->resetAfterTest();
        $this->setAdminUser();
        $CFG->sitepolicyhandler = 'tool_profilepolicy';
        $field = $this->getDataGenerator()->create_custom_profile_field([
            'shortname' => 'policydepartment', 'name' => 'Policy department', 'datatype' => 'text',
            'locked' => 1, 'signup' => 0,
        ]);
        $specific = rules::save((object)[
            'name' => 'Research', 'field' => $field->shortname, 'mode' => 'equals', 'value' => 'Research',
        ]);
        $nonempty = rules::save((object)[
            'name' => 'All departments', 'field' => $field->shortname, 'mode' => 'nonempty', 'value' => '',
        ]);
        $versions = [];
        foreach ([0, $specific, $nonempty] as $group) {
            $policy = helper::add_policy(['targetgroup' => $group]);
            api::make_current($policy->get('id'));
            $versions[] = (int)$policy->get('id');
        }
        $user = $this->getDataGenerator()->create_user();
        $DB->insert_record('user_info_data', (object)[
            'userid' => $user->id, 'fieldid' => $field->id, 'data' => 'Research', 'dataformat' => 0,
        ]);
        $this->assertSame([0, $specific, $nonempty], targeting::groups($user->id));
        $this->setUser($user);
        api::accept_policies($versions);
        $before = $DB->get_records('tool_profilepolicy_accept', ['userid' => $user->id], 'id');
        $snapshot = json_decode(reset($before)->assignment, true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame(2, $snapshot['version']);
        $this->assertArrayNotHasKey('profilevalues', $snapshot);
        $this->assertSame($field->shortname, $snapshot['rules'][0]['field']);
        $DB->set_field('user_info_data', 'data', '', ['userid' => $user->id, 'fieldid' => $field->id]);
        api::update_policyagreed($user->id);
        $this->assertSame([0], targeting::groups($user->id));
        $this->assertEquals($before, $DB->get_records('tool_profilepolicy_accept', ['userid' => $user->id], 'id'));
        $this->assertFalse(api::can_accept_policies([$versions[1]]));
        $this->assertTrue(api::can_accept_policies([$versions[0]]));
    }

    /** Check the real document, summary, fragment, file and consent boundaries with synthetic profiles. */
    public function test_private_documents(): void {
        global $CFG, $DB, $PAGE;
        $this->resetAfterTest();
        $this->setAdminUser();
        $CFG->sitepolicyhandler = 'tool_profilepolicy';
        require_once($CFG->dirroot . '/admin/tool/profilepolicy/lib.php');
        $field = $this->getDataGenerator()->create_custom_profile_field([
            'shortname' => 'policyrole', 'name' => 'Assignment', 'datatype' => 'text', 'locked' => 1, 'signup' => 0,
        ]);
        $student = $this->getDataGenerator()->create_user();
        $teacher = $this->getDataGenerator()->create_user();
        $delegate = $this->getDataGenerator()->create_user();
        $context = \context_system::instance();
        $role = create_role('Representative', 'policydelegate', '');
        assign_capability('tool/profilepolicy:acceptbehalf', CAP_ALLOW, $role, $context->id);
        role_assign($role, $delegate->id, \context_user::instance($teacher->id)->id);
        accesslib_clear_all_caches_for_unit_testing();
        $docs = [];
        foreach (['Student' => $student, 'Teacher' => $teacher] as $name => $user) {
            $rule = rules::save((object)[
                'field' => $field->shortname, 'name' => $name, 'mode' => 'equals', 'value' => $name,
            ]);
            $DB->insert_record('user_info_data', (object)[
                'userid' => $user->id, 'fieldid' => $field->id, 'data' => $name, 'dataformat' => 0,
            ]);
            $doc = helper::add_policy(['name' => $name, 'targetgroup' => $rule]);
            api::make_current($doc->get('id'));
            $docs[] = api::get_policy_version($doc->get('id'));
        }
        [$own, $other] = $docs;
        $this->assertTrue(api::can_user_view_policy_version($other));
        $this->setUser($student);
        $this->assertTrue(api::has_visible_versions());
        $this->assertEquals([$own->id], array_column(api::visible_versions(), 'id'));
        $this->assertFalse(api::can_user_view_policy_version($other));
        $this->assertFalse(api::can_user_view_policy_version($other, $teacher->id));
        $this->assertFalse(api::can_accept_policies([$other->id]));
        $this->assertEmpty(api::get_policies_with_acceptances($teacher->id));
        $this->assertEmpty(external::get_policy_version($other->id, $teacher->id)['result']);
        $this->assertEmpty(external::get_policy_version($other->id)['result']);
        $this->assertSame('Student', external::get_policy_version($own->id)['result']['policy']['name']);
        $renderer = $PAGE->get_renderer('tool_profilepolicy');
        $list = (new output\page_viewalldoc(''))->export_for_template($renderer);
        $this->assertEquals([$own->id], array_column($list->policies, 'id'));
        foreach ([null, $other->id] as $id) {
            try {
                new output\page_viewdoc($other->policyid, $id, null, null, false);
                $this->fail('Unexpected access');
            } catch (\moodle_exception $e) {
                $this->assertSame('errorusercantviewpolicyversion', $e->errorcode);
            }
        }
        try {
            new output\page_nopermission([], $teacher->id);
            $this->fail('Unexpected representation');
        } catch (\required_capability_exception $e) {
            $this->assertSame('nopermissions', $e->errorcode);
        }
        foreach (['policydocumentsummary', 'policydocumentcontent'] as $area) {
            get_file_storage()->create_file_from_string([
                'contextid' => $context->id, 'component' => 'tool_profilepolicy', 'filearea' => $area,
                'itemid' => $other->id, 'filepath' => '/', 'filename' => 'private.txt',
            ], 'Private');
            $this->assertFalse(tool_profilepolicy_pluginfile(null, null, $context, $area, [$other->id, 'private.txt'], false));
        }
        $this->setUser($delegate);
        $this->assertTrue(api::can_user_view_policy_version($other, $teacher->id));
        $this->assertTrue(api::can_user_view_policy_version($other));
        $this->assertFalse(api::can_user_view_policy_version($own));
        $this->assertFalse(api::has_visible_versions());
        api::accept_policies([$other->id], $teacher->id);
        // Reload the account after the representative changed its policyagreed flag.
        $this->setUser($teacher->id);
        $this->assertNotEmpty($DB->get_field('user', 'policyagreed', ['id' => $teacher->id]));
        $DB->set_field('user_info_data', 'data', 'Student', ['userid' => $teacher->id, 'fieldid' => $field->id]);
        $this->assertTrue(api::can_user_view_policy_version($other));
        $this->assertFalse(api::can_accept_policies([$other->id]));
        $this->assertEquals([$own->id], array_column(api::visible_versions(), 'id'));
        api::update_policyagreed();
        $this->assertEmpty($DB->get_field('user', 'policyagreed', ['id' => $teacher->id]));
        api::accept_policies([$own->id]);
        $this->assertNotEmpty($DB->get_field('user', 'policyagreed', ['id' => $teacher->id]));
    }

    /** Unauthenticated and guest sessions can only read explicit active guest documents. */
    public function test_public_documents(): void {
        global $CFG;
        $this->resetAfterTest();
        $this->setAdminUser();
        $CFG->sitepolicyhandler = 'tool_profilepolicy';
        $user = $this->getDataGenerator()->create_user();
        foreach ([policy_version::AUDIENCE_ALL, policy_version::AUDIENCE_LOGGEDIN] as $audience) {
            $doc = helper::add_policy(['audience' => $audience]);
            api::make_current($doc->get('id'));
            $this->assertFalse(api::can_user_view_policy_version(api::get_policy_version($doc->get('id')), null, 0));
        }
        $this->setGuestUser();
        $this->assertFalse(api::has_visible_versions());
        $this->assertEmpty(api::visible_versions());
        $this->assertNull(privacy\local\sitepolicy\handler::get_embed_url(true));
        $this->setAdminUser();
        $guest = helper::add_policy(['audience' => policy_version::AUDIENCE_GUESTS]);
        api::make_current($guest->get('id'));
        $version = api::get_policy_version($guest->get('id'));
        foreach ([0, $CFG->siteguest] as $id) {
            $this->setUser($id);
            $this->assertTrue(api::has_visible_versions());
            $this->assertEquals([$version->id], array_column(api::visible_versions(), 'id'));
            $this->assertTrue(api::can_user_view_policy_version($version));
            $this->assertFalse(api::can_user_view_policy_version($version, $user->id));
            $this->assertEmpty(api::list_applicable_versions($id));
            $this->assertEmpty(external::get_policy_version($doc->get('id'))['result']);
            $this->assertNotEmpty(external::get_policy_version($version->id)['result']);
        }
        $this->setUser($user);
        $this->assertFalse(api::can_user_view_policy_version($version));
        $this->assertCount(2, api::visible_versions());
    }

    /** Minor edits must not turn a private document into a public one. */
    public function test_private_audience_change(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $doc = helper::add_policy();
        api::make_current($doc->get('id'));
        $version = new policy_version($doc->get('id'));
        $version->set('audience', policy_version::AUDIENCE_GUESTS);
        try {
            $version->update();
            $this->fail('A minor edit made an existing policy public');
        } catch (\moodle_exception $e) {
            $this->assertSame('targetminorerror', $e->errorcode);
        }
        $this->assertEmpty(api::get_current_versions_ids(policy_version::AUDIENCE_GUESTS));
    }

    /** Deleted rule IDs are never reused; document versions protect their referenced rule. */
    public function test_rule_ids_and_document_references_are_permanent(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $field = $this->getDataGenerator()->create_custom_profile_field([
            'shortname' => 'policyreference', 'name' => 'Policy reference', 'datatype' => 'text',
            'locked' => 1, 'signup' => 0,
        ]);
        $data = (object)['name' => 'Referenced group', 'field' => $field->shortname, 'mode' => 'nonempty', 'value' => ''];
        $first = rules::save($data);
        rules::delete($first);
        $second = rules::save($data);
        $this->assertGreaterThan($first, $second);
        helper::add_policy(['targetgroup' => $second]);
        $this->assertTrue(rules::referenced($second));
        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('rulereferenced', 'tool_profilepolicy'));
        rules::delete($second);
    }

    /** An unsafe profile field must stop assignment instead of silently removing requirements. */
    public function test_unlocking_a_configured_field_blocks_assignment(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $field = $this->getDataGenerator()->create_custom_profile_field([
            'shortname' => 'policylocked', 'name' => 'Policy locked', 'datatype' => 'text', 'locked' => 1, 'signup' => 0,
        ]);
        rules::save((object)['name' => 'Locked group', 'field' => $field->shortname, 'mode' => 'nonempty', 'value' => '']);
        $user = $this->getDataGenerator()->create_user();
        $DB->set_field('user_info_field', 'locked', 0, ['id' => $field->id]);
        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('invalidtargetfield', 'tool_profilepolicy'));
        targeting::groups($user->id);
    }
}
