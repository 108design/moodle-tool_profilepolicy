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
