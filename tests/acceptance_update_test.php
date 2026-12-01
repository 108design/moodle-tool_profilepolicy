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
 * Regression coverage for mixed acceptance inserts and updates.
 *
 * @package tool_profilepolicy
 * @copyright 2026 Andreas Giesen
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class acceptance_update_test extends \advanced_testcase {
    /**
     * Exercise both statuses and both database row orders.
     *
     * @return array
     */
    public static function mixed_status_provider(): array {
        return [
            'accept, insert then update' => [1, false],
            'accept, update then insert' => [1, true],
            'decline, insert then update' => [0, false],
            'decline, update then insert' => [0, true],
        ];
    }

    /**
     * Updating an existing response must retain its identity and original creation time.
     *
     * @param int $status Requested response
     * @param bool $existingfirst Whether the existing response has the lower policy version ID
     */
    #[DataProvider('mixed_status_provider')]
    public function test_mixed_new_and_existing_responses(int $status, bool $existingfirst): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $policies = [];
        for ($i = 0; $i < 2; $i++) {
            $policy = helper::add_policy(['optional' => policy_version::AGREEMENT_OPTIONAL]);
            api::make_current($policy->get('id'));
            $policies[] = $policy->get('id');
        }
        $userid = $this->getDataGenerator()->create_user()->id;
        $this->setUser($userid);
        $existingversion = $policies[$existingfirst ? 0 : 1];
        if ($status) {
            api::decline_policies($existingversion);
        } else {
            api::accept_policies($existingversion);
        }
        $existing = $DB->get_record('tool_profilepolicy_accept',
            ['userid' => $userid, 'policyversionid' => $existingversion], '*', MUST_EXIST);
        $DB->set_field('tool_profilepolicy_accept', 'timecreated', 1234567890, ['id' => $existing->id]);

        if ($status) {
            api::accept_policies($policies);
        } else {
            api::decline_policies($policies);
        }

        $records = $DB->get_records('tool_profilepolicy_accept', ['userid' => $userid], 'policyversionid');
        $this->assertCount(2, $records);
        $this->assertEquals($policies, array_column(array_values($records), 'policyversionid'));
        foreach ($records as $record) {
            $this->assertEquals($status, $record->status);
            $this->assertEquals($userid, $record->userid);
            if ($record->policyversionid == $existingversion) {
                $this->assertEquals($existing->id, $record->id);
                $this->assertEquals(1234567890, $record->timecreated);
            } else {
                $this->assertGreaterThan(1234567890, $record->timecreated);
            }
        }
    }
}
