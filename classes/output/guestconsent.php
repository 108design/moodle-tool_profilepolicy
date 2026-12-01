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
 * Provides {@link tool_profilepolicy\output\renderer} class.
 *
 * @package     tool_profilepolicy
 * @category    output
 * @copyright   2018 Sara Arjona <sara@moodle.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tool_profilepolicy\output;

defined('MOODLE_INTERNAL') || die();

use moodle_url;
use renderable;
use renderer_base;
use templatable;
use tool_profilepolicy\api;
use tool_profilepolicy\policy_version;

/**
 * Renderer for the policies plugin.
 *
 * @copyright 2018 Sara Arjona <sara@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class guestconsent implements renderable, templatable {

    /**
     * Export the page data for the mustache template.
     *
     * @param renderer_base $output renderer to be used to render the page elements.
     * @return stdClass
     */
    public function export_for_template(renderer_base $output) {
        global $PAGE;

        $data = (object) [];
        $data->pluginbaseurl = (new moodle_url('/admin/tool/profilepolicy'))->out(true);
        if (strpos(qualified_me(), '/tool/profilepolicy/view.php') === false) {
            // Current page is not a policy doc, so returnurl parameter will be it.
            $data->returnurl = qualified_me();
        } else {
            // If current page is also a policy doc to view, get previous returnurl parameter to avoid error.
            $returnurl = $PAGE->url->get_param('returnurl');
            if (isset($returnurl)) {
                $data->returnurl = $returnurl;
            }
        }
        $data->returnurl = urlencode($data->returnurl);

        $policies = \tool_profilepolicy\targeting::filter(
            api::list_current_versions(policy_version::AUDIENCE_GUESTS), 0);
        $data->policies = array_values($policies);
        $data->haspolicies = !empty($policies);

        return $data;
    }
}
