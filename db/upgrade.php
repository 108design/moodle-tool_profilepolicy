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
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Plugin upgrade steps are defined here.
 *
 * @package     tool_profilepolicy
 * @category    upgrade
 * @copyright   2018 David Mudrák <david@moodle.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Execute the plugin upgrade steps from the given old version.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_tool_profilepolicy_upgrade($oldversion) {
    global $DB;
    if ($oldversion < 2026113001) {
        $table = new xmldb_table('tool_profilepolicy_versions');
        $field = new xmldb_field('targetgroup', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0', 'audience');
        $DB->get_manager()->change_field_precision($table, $field);
        if (get_config('tool_profilepolicy', 'rules') === false) {
            $rows = [];
            foreach ([1 => 'participant', 2 => 'lecturer'] as $id => $legacy) {
                $rows[] = ['id' => $id, 'name' => get_string('target' . $legacy, 'tool_profilepolicy'),
                    'field' => (string)get_config('tool_profilepolicy', $legacy . 'field'),
                    'mode' => get_config('tool_profilepolicy', $legacy . 'mode') ?: 'nonempty',
                    'value' => (string)get_config('tool_profilepolicy', $legacy . 'value'), 'timemodified' => time()];
            }
            set_config('rules', json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), 'tool_profilepolicy');
            set_config('nextruleid', 3, 'tool_profilepolicy');
        }
        foreach (['participant', 'lecturer'] as $legacy) {
            foreach (['field', 'mode', 'value'] as $suffix) {
                unset_config($legacy . $suffix, 'tool_profilepolicy');
            }
        }
        upgrade_plugin_savepoint(true, 2026113001, 'tool', 'profilepolicy');
    }
    // Automatically generated Moodle v4.4.0 release upgrade line.
    // Put any upgrade step following this.

    // Automatically generated Moodle v4.5.0 release upgrade line.
    // Put any upgrade step following this.

    // Automatically generated Moodle v5.0.0 release upgrade line.
    // Put any upgrade step following this.

    // Automatically generated Moodle v5.1.0 release upgrade line.
    // Put any upgrade step following this.

    // Automatically generated Moodle v5.2.0 release upgrade line.
    // Put any upgrade step following this.

    // Automatically generated Moodle v5.3.0 release upgrade line.
    // Put any upgrade step following this.

    return true;
}
