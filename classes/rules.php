<?php
// This file is part of Moodle - https://moodle.org/
// Moodle is free software under the GNU GPL v3 or later.
namespace tool_profilepolicy;
defined('MOODLE_INTERNAL') || die();

/**
 * Named, extensible profile rules with permanent document references.
 * @package tool_profilepolicy
 * @copyright 2026 Andreas Giesen
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class rules {
    public static function all(): array {
        global $DB;
        $json = $DB->get_field('config_plugins', 'value', ['plugin' => 'tool_profilepolicy', 'name' => 'rules']);
        $rows = $json ? json_decode($json, true, 512, JSON_THROW_ON_ERROR) : [];
        $rules = [];
        foreach ($rows as $row) {
            $rules[(int)$row['id']] = (object)$row;
        }
        ksort($rules);
        return $rules;
    }

    public static function name(int $id): string {
        return $id === 0 ? get_string('targetcommon', 'tool_profilepolicy')
            : (self::all()[$id]->name ?? get_string('missingrule', 'tool_profilepolicy', $id));
    }

    public static function field_choices(): array {
        global $DB;
        $choices = ['' => get_string('notselected', 'tool_profilepolicy')];
        foreach ($DB->get_records('user_info_field', ['locked' => 1, 'signup' => 0], 'name') as $field) {
            $choices[$field->shortname] = format_string($field->name) . ' (' . $field->shortname . ')';
        }
        return $choices;
    }

    public static function validate(object $rule): array {
        global $DB;
        $errors = [];
        if (trim($rule->name ?? '') === '' || \core_text::strlen($rule->name ?? '') > 255) {
            $errors['name'] = get_string('rulenameerror', 'tool_profilepolicy');
        }
        $field = $DB->get_record('user_info_field', ['shortname' => $rule->field ?? '']);
        if (!$field || !$field->locked || $field->signup) {
            $errors['field'] = get_string('invalidtargetfield', 'tool_profilepolicy');
        }
        if (!in_array($rule->mode ?? '', ['nonempty', 'equals'], true)) {
            $errors['mode'] = get_string('rulemodeerror', 'tool_profilepolicy');
        }
        if (($rule->mode ?? '') === 'equals' && trim($rule->value ?? '') === '') {
            $errors['value'] = get_string('rulevalueerror', 'tool_profilepolicy');
        }
        if ($field && $field->datatype === 'checkbox') {
            if (($rule->mode ?? '') !== 'equals' || !in_array((string)($rule->value ?? ''), ['0', '1'], true)) {
                $errors['value'] = get_string('rulecheckboxerror', 'tool_profilepolicy');
            }
        } else if (($rule->mode ?? '') === 'nonempty' && trim($rule->value ?? '') !== '') {
            $errors['value'] = get_string('rulevalueunused', 'tool_profilepolicy');
        }
        return $errors;
    }

    public static function condition_label(object $rule): string {
        global $DB;
        if ($DB->get_field('user_info_field', 'datatype', ['shortname' => $rule->field]) === 'checkbox') {
            if ($rule->mode !== 'nonempty' && ($rule->mode !== 'equals' || !in_array($rule->value, ['0', '1'], true))) {
                return get_string('rulecheckboxerror', 'tool_profilepolicy');
            }
            return get_string($rule->mode === 'nonempty' || $rule->value === '1' ? 'rulechecked' : 'ruleunchecked',
                'tool_profilepolicy');
        }
        $label = get_string($rule->mode === 'equals' ? 'ruleequals' : 'rulenonempty', 'tool_profilepolicy');
        return $rule->mode === 'equals' ? $label . ': ' . s($rule->value) : $label;
    }

    private static function write(array $rows): void {
        $new = json_encode(array_values($rows), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        set_config('rules', $new, 'tool_profilepolicy');
    }

    public static function save(object $data, int $id = 0): int {
        global $DB;
        require_capability('moodle/site:config', \context_system::instance());
        if ($errors = self::validate($data)) {
            throw new \moodle_exception('invalidrule', 'tool_profilepolicy', '', reset($errors));
        }
        $lock = \core\lock\lock_config::get_lock_factory('tool_profilepolicy')->get_lock('rules', 10);
        if (!$lock) {
            throw new \moodle_exception('rulebusy', 'tool_profilepolicy');
        }
        try {
            $rows = self::all();
            if ($id && !isset($rows[$id])) {
                throw new \moodle_exception('missingrule', 'tool_profilepolicy', '', $id);
            }
            if (!$id) {
                $next = $DB->get_field('config_plugins', 'value', ['plugin' => 'tool_profilepolicy', 'name' => 'nextruleid']);
                $id = max((int)$next, $rows ? max(array_keys($rows)) + 1 : 1);
                set_config('nextruleid', $id + 1, 'tool_profilepolicy');
            }
            $rows[$id] = (object)['id' => $id, 'name' => trim($data->name), 'field' => $data->field,
                'mode' => $data->mode, 'value' => trim($data->value ?? ''), 'timemodified' => time()];
            self::write($rows);
            return $id;
        } finally {
            $lock->release();
        }
    }

    public static function referenced(int $id): bool {
        global $DB;
        return $DB->record_exists('tool_profilepolicy_versions', ['targetgroup' => $id]);
    }

    public static function delete(int $id): void {
        require_capability('moodle/site:config', \context_system::instance());
        $lock = \core\lock\lock_config::get_lock_factory('tool_profilepolicy')->get_lock('rules', 10);
        if (!$lock) {
            throw new \moodle_exception('rulebusy', 'tool_profilepolicy');
        }
        try {
            if (self::referenced($id)) {
                throw new \moodle_exception('rulereferenced', 'tool_profilepolicy');
            }
            $rows = self::all();
            if (!isset($rows[$id])) {
                throw new \moodle_exception('missingrule', 'tool_profilepolicy', '', $id);
            }
            unset($rows[$id]);
            self::write($rows);
        } finally {
            $lock->release();
        }
    }
}
