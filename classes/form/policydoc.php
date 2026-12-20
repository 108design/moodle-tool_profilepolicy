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
 * Provides {@link tool_profilepolicy\form\policydoc} class.
 *
 * @package     tool_profilepolicy
 * @category    output
 * @copyright   2018 David Mudrák <david@moodle.com>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tool_profilepolicy\form;

use context_system;
use html_writer;
use moodleform;
use tool_profilepolicy\api;
use tool_profilepolicy\policy_version;

defined('MOODLE_INTERNAL') || die();

/**
 * Defines the form for editing a policy document version.
 *
 * @copyright 2018 David Mudrak <david@moodle.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class policydoc extends moodleform {

    /**
     * Defines the form fields.
     */
    public function definition() {

        $mform = $this->_form;
        $formdata = $this->_customdata['formdata'];

        $mform->addElement('text', 'name', get_string('policydocname', 'tool_profilepolicy'), ['maxlength' => 1333]);
        $mform->settype('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');
        $mform->addRule('name', get_string('maximumchars', '', 1333), 'maxlength', 1333, 'client');

        $options = [];
        foreach ([policy_version::TYPE_SITE,
                  policy_version::TYPE_PRIVACY,
                  policy_version::TYPE_THIRD_PARTY,
                  policy_version::TYPE_OTHER] as $type) {
            $options[$type] = get_string('policydoctype'.$type, 'tool_profilepolicy');
        }
        $mform->addElement('select', 'type', get_string('policydoctype', 'tool_profilepolicy'), $options);

        $options = [];
        foreach ([policy_version::AUDIENCE_ALL,
                  policy_version::AUDIENCE_LOGGEDIN,
                  policy_version::AUDIENCE_GUESTS] as $audience) {
            $options[$audience] = get_string('policydocaudience'.$audience, 'tool_profilepolicy');
        }
        $mform->addElement('select', 'audience', get_string('policydocaudience', 'tool_profilepolicy'), $options);
        $mform->addHelpButton('audience', 'policydocaudience', 'tool_profilepolicy');
        $mform->addElement('html', '<span data-profilepolicy-field-help="audience">'
            . \tool_profilepolicy\local\admin_help::icon('documents') . '</span>');
        $targets = [0 => get_string('targetcommon', 'tool_profilepolicy')];
        foreach (\tool_profilepolicy\rules::all() as $id => $rule) {
            $targets[$id] = $rule->name;
        }
        $mform->addElement('select', 'targetgroup', get_string('targetgroup', 'tool_profilepolicy'), $targets);
        $mform->addHelpButton('targetgroup', 'targetgroup', 'tool_profilepolicy');
        $mform->addElement('html', '<span data-profilepolicy-field-help="targetgroup">'
            . \tool_profilepolicy\local\admin_help::icon('documents') . '</span>');

        if (empty($formdata->id)) {
            $default = userdate(time(), get_string('strftimedate', 'core_langconfig'));
        } else {
            $default = userdate($formdata->timecreated, get_string('strftimedate', 'core_langconfig'));
        }
        $mform->addElement('text', 'revision', get_string('policydocrevision', 'tool_profilepolicy'),
            ['maxlength' => 1333, 'placeholder' => $default]);
        $mform->settype('revision', PARAM_TEXT);
        $mform->addRule('revision', get_string('maximumchars', '', 1333), 'maxlength', 1333, 'client');

        $mform->addElement('editor', 'summary_editor', get_string('policydocsummary', 'tool_profilepolicy'), ['rows' => 7],
            api::policy_summary_field_options());
        $mform->addRule('summary_editor', null, 'required', null, 'client');

        $mform->addElement('editor', 'content_editor', get_string('policydoccontent', 'tool_profilepolicy'), null,
            api::policy_content_field_options());
        $mform->addRule('content_editor', null, 'required', null, 'client');

        $mform->addElement('selectyesno', 'agreementstyle', get_string('policypriorityagreement', 'tool_profilepolicy'));

        $mform->addElement('selectyesno', 'optional', get_string('policydocoptional', 'tool_profilepolicy'));
        $mform->addElement('textarea', 'confirmationtext', get_string('confirmationtext', 'tool_profilepolicy'),
            ['rows' => 4, 'cols' => 70]);
        $mform->setType('confirmationtext', PARAM_TEXT);
        $mform->addHelpButton('confirmationtext', 'confirmationtext', 'tool_profilepolicy');
        $mform->addElement('html', '<span data-profilepolicy-field-help="confirmationtext">'
            . \tool_profilepolicy\local\admin_help::icon('documents') . '</span>');

        if (!$formdata->id || $formdata->status == policy_version::STATUS_DRAFT) {
            // Creating a new version or editing a draft/archived version.
            $mform->addElement('hidden', 'minorchange');
            $mform->setType('minorchange', PARAM_INT);

            $statusgrp = [
                $mform->createElement('radio', 'status', '', get_string('status'.policy_version::STATUS_ACTIVE, 'tool_profilepolicy'),
                    policy_version::STATUS_ACTIVE),
                $mform->createElement('radio', 'status', '', get_string('status'.policy_version::STATUS_DRAFT, 'tool_profilepolicy'),
                    policy_version::STATUS_DRAFT),
                $mform->createElement('static', 'statusinfo', '', html_writer::div(get_string('statusinfo', 'tool_profilepolicy'),
                    'muted text-muted')),
            ];
            $mform->addGroup($statusgrp, null, get_string('status', 'tool_profilepolicy'), ['<br>'], false);

        } else {
            // Editing an active version.
            $mform->addElement('hidden', 'status', policy_version::STATUS_ACTIVE);
            $mform->setType('status', PARAM_INT);

            $statusgrp = [
                $mform->createElement('checkbox', 'minorchange', '', get_string('minorchange', 'tool_profilepolicy')),
                $mform->createElement('static', 'minorchangeinfo', '',
                    html_writer::div(get_string('minorchangeinfo', 'tool_profilepolicy'), 'muted text-muted')),
            ];
            $mform->addGroup($statusgrp, null, get_string('status', 'tool_profilepolicy'), ['<br>'], false);
        }

        // Add "Save" button and, optionally, "Save as draft".
        $buttonarray = [];
        $buttonarray[] = $mform->createElement('submit', 'save', get_string('save', 'tool_profilepolicy'));
        if ($formdata->id && $formdata->status == policy_version::STATUS_ACTIVE) {
            $buttonarray[] = $mform->createElement('submit', 'saveasdraft', get_string('saveasdraft', 'tool_profilepolicy'));
        }
        $buttonarray[] = $mform->createElement('cancel');
        $mform->addGroup($buttonarray, 'buttonar', '', array(' '), false);
        $mform->closeHeaderBefore('buttonar');

        $this->set_data($formdata);
    }

    /**
     * Form validation
     *
     * @param array $data array of ("fieldname"=>value) of submitted data
     * @param array $files array of uploaded files "element_name"=>tmp_file_path
     * @return array of "element_name"=>"error_description" if there are errors,
     *         or an empty array if everything is OK (true allowed for backwards compatibility too).
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        if (!empty($data['targetgroup']) && (int)$data['audience'] === policy_version::AUDIENCE_GUESTS) {
            $errors['targetgroup'] = get_string('targetguesterror', 'tool_profilepolicy');
        }
        if (!empty($data['minorchange']) && !empty($data['id'])) {
            $original = new policy_version($data['id']);
            if ((int)$original->get('targetgroup') !== (int)$data['targetgroup']
                    || (int)$original->get('audience') !== (int)$data['audience']) {
                $errors['minorchange'] = get_string('targetminorerror', 'tool_profilepolicy');
            }
        }
        if (!empty($data['minorchange']) && !empty($data['saveasdraft'])) {
            // If minorchange is checked and "save as draft" is pressed - return error.
            $errors['minorchange'] = get_string('errorsaveasdraft', 'tool_profilepolicy');
        }
        return $errors;
    }

    /**
     * Return submitted data if properly submitted or returns NULL if validation fails or
     * if there is no submitted data.
     *
     * @return object submitted data; NULL if not valid or not submitted or cancelled
     */
    public function get_data() {
        if ($data = parent::get_data()) {
            if (!empty($data->saveasdraft)) {
                $data->status = policy_version::STATUS_DRAFT;
            }
        }
        return $data;
    }
}
