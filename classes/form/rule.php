<?php
// This file is part of Moodle - https://moodle.org/
// Moodle is free software under the GNU GPL v3 or later.
namespace tool_profilepolicy\form;
defined('MOODLE_INTERNAL') || die();
require_once($CFG->libdir . '/formslib.php');

/**
 * Administrative form for one reusable profile rule.
 * @package tool_profilepolicy
 * @copyright 2026 Andreas Giesen
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class rule extends \moodleform {
    public function definition() {
        global $DB;
        $mform = $this->_form;
        $mform->addElement('hidden', 'id', 0);
        $mform->setType('id', PARAM_INT);
        $mform->addElement('text', 'name', get_string('rulename', 'tool_profilepolicy'), ['maxlength' => 255]);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');
        $mform->addElement('select', 'field', get_string('rulefield', 'tool_profilepolicy'),
            \tool_profilepolicy\rules::field_choices());
        $mform->addHelpButton('field', 'rulefield', 'tool_profilepolicy');
        $mform->addElement('html', '<span data-profilepolicy-field-help="field">'
            . \tool_profilepolicy\local\admin_help::icon('rules') . '</span>');
        $mform->addElement('select', 'mode', get_string('rulemode', 'tool_profilepolicy'), [
            'nonempty' => get_string('rulenonempty', 'tool_profilepolicy'),
            'equals' => get_string('ruleequals', 'tool_profilepolicy'),
        ]);
        $mform->addElement('select', 'checkboxstate', get_string('checkboxstate', 'tool_profilepolicy'), [
            '1' => get_string('rulechecked', 'tool_profilepolicy'),
            '0' => get_string('ruleunchecked', 'tool_profilepolicy'),
        ]);
        $mform->setDefault('checkboxstate', '1');
        $mform->addHelpButton('checkboxstate', 'checkboxstate', 'tool_profilepolicy');
        $mform->addElement('text', 'value', get_string('rulevalue', 'tool_profilepolicy'));
        $mform->setType('value', PARAM_TEXT);
        $mform->setDefault('value', '');
        $mform->addHelpButton('value', 'rulevalue', 'tool_profilepolicy');
        $mform->hideIf('mode', 'field', 'eq', '');
        $mform->hideIf('value', 'field', 'eq', '');
        $mform->hideIf('checkboxstate', 'field', 'eq', '');
        $mform->hideIf('value', 'mode', 'neq', 'equals');
        foreach ($DB->get_records('user_info_field', ['locked' => 1, 'signup' => 0]) as $field) {
            if ($field->datatype === 'checkbox') {
                $mform->hideIf('mode', 'field', 'eq', $field->shortname);
                $mform->hideIf('value', 'field', 'eq', $field->shortname);
            } else {
                $mform->hideIf('checkboxstate', 'field', 'eq', $field->shortname);
            }
        }
        $this->add_action_buttons();
    }

    private function is_checkbox(string $shortname): bool {
        global $DB;
        return $DB->get_field('user_info_field', 'datatype', ['shortname' => $shortname]) === 'checkbox';
    }

    private function normalise(object $data): object {
        $data = clone $data;
        if ($this->is_checkbox($data->field ?? '')) {
            $data->mode = 'equals';
            $data->value = (string)($data->checkboxstate ?? '');
        } else if (($data->mode ?? '') === 'nonempty') {
            $data->value = '';
        }
        return $data;
    }

    public function set_data($defaultvalues) {
        $data = (object)(array)$defaultvalues;
        if ($this->is_checkbox($data->field ?? '')) {
            $data->checkboxstate = ($data->mode ?? '') === 'nonempty' ? '1' : (string)$data->value;
        }
        parent::set_data($data);
    }

    public function get_data() {
        $data = parent::get_data();
        return $data ? $this->normalise($data) : $data;
    }

    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        if ($this->is_checkbox($data['field'] ?? '')
                && !in_array((string)($data['checkboxstate'] ?? ''), ['0', '1'], true)) {
            $errors['checkboxstate'] = get_string('rulecheckboxerror', 'tool_profilepolicy');
        }
        return $errors + \tool_profilepolicy\rules::validate($this->normalise((object)$data));
    }
}
