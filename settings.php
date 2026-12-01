<?php
// This file is part of Moodle - http://moodle.org/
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
 * Plugin administration pages are defined here.
 *
 * @package     tool_profilepolicy
 * @copyright   2018 David Mudrák <david@moodle.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $ADMIN->add('privacy', new admin_externalpage('tool_profilepolicy_managerules',
        new lang_string('pluginname', 'tool_profilepolicy'), new moodle_url('/admin/tool/profilepolicy/rules.php'),
        'moodle/site:config'));
}

// Do nothing if we are not set as the site policies handler.
if (empty($CFG->sitepolicyhandler) || $CFG->sitepolicyhandler !== 'tool_profilepolicy') {
    return;
}

$managecaps = [
    'tool/profilepolicy:managedocs',
    'tool/profilepolicy:viewacceptances',
];

if ($hassiteconfig || has_any_capability($managecaps, context_system::instance())) {

    $ADMIN->add('privacy', new admin_externalpage(
        'tool_profilepolicy_managedocs',
        new lang_string('managepolicies', 'tool_profilepolicy'),
        new moodle_url('/admin/tool/profilepolicy/managedocs.php'),
        ['tool/profilepolicy:managedocs', 'tool/profilepolicy:viewacceptances']
    ));
    $ADMIN->add('privacy', new admin_externalpage(
        'tool_profilepolicy_accept',
        new lang_string('useracceptances', 'tool_profilepolicy'),
        new moodle_url('/admin/tool/profilepolicy/acceptances.php'),
        ['tool/profilepolicy:viewacceptances']
    ));
}
