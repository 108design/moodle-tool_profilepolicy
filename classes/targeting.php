<?php
// This file is part of Moodle - https://moodle.org/
// Moodle is free software under the GNU GPL v3 or later.
namespace tool_profilepolicy;
defined('MOODLE_INTERNAL') || die();

/**
 * Shared server-side rule evaluation for consent, reports and session checks.
 * @package tool_profilepolicy
 * @copyright 2026 Andreas Giesen
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class targeting {
    public const COMMON = 0;

    private static function field(object $rule): ?object {
        global $DB;
        if ($rule->field === '') {
            return null;
        }
        $field = $DB->get_record('user_info_field', ['shortname' => $rule->field]);
        if (!$field || !$field->locked || $field->signup
                || !in_array($rule->mode, ['nonempty', 'equals'], true)
                || ($field->datatype === 'checkbox' && $rule->mode === 'equals'
                    && !in_array($rule->value, ['0', '1'], true))
                || ($rule->mode === 'equals' && trim($rule->value) === '')) {
            throw new \moodle_exception('invalidtargetfield', 'tool_profilepolicy');
        }
        return $field;
    }

    public static function groups(int $userid): array {
        global $CFG, $DB;
        $groups = [self::COMMON];
        if (!$userid || $userid == $CFG->siteguest) {
            return $groups;
        }
        foreach (rules::all() as $id => $rule) {
            if (!$field = self::field($rule)) {
                continue;
            }
            $stored = $DB->get_field('user_info_data', 'data', ['userid' => $userid, 'fieldid' => $field->id]);
            $value = trim((string)($stored === false && $field->datatype === 'checkbox'
                ? (trim((string)$field->defaultdata) === '1' ? '1' : '0') : $stored));
            if ($field->datatype === 'checkbox' && $value === '') {
                $value = '0';
            }
            $matches = $rule->mode === 'equals' ? $value === trim($rule->value)
                : ($value !== '' && !($field->datatype === 'checkbox' && $value === '0'));
            if ($matches) {
                $groups[] = $id;
            }
        }
        return $groups;
    }

    public static function applies(object $version, int $userid): bool {
        return in_array((int)($version->targetgroup ?? 0), self::groups($userid), true);
    }

    public static function snapshot(int $userid): string {
        return json_encode(['version' => 2, 'groups' => self::groups($userid), 'rules' => array_values(rules::all())],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }

    public static function filter(array $versions, int $userid): array {
        $groups = self::groups($userid);
        return array_values(array_filter($versions, static function($version) use ($groups) {
            return in_array((int)($version->targetgroup ?? 0), $groups, true);
        }));
    }

    public static function sql_for_group(int $group, string $useralias, string $prefix): array {
        global $DB;
        if ($group === self::COMMON) {
            return ['1=1', []];
        }
        $rule = rules::all()[$group] ?? null;
        if (!$rule) {
            throw new \moodle_exception('missingrule', 'tool_profilepolicy', '', $group);
        }
        if (!$field = self::field($rule)) {
            return ['1=0', []];
        }
        $text = $DB->sql_compare_text('TRIM(pd.data)');
        if ($field->datatype === 'checkbox') {
            $text = $DB->sql_compare_text("COALESCE(NULLIF(TRIM(pd.data), ''), '0')");
        }
        $equals = $rule->mode === 'equals';
        $match = $equals ? $DB->sql_equal($text, ':' . $prefix . 'value', true, true) : "$text <> ''";
        if (!$equals && $field->datatype === 'checkbox') {
            $match .= " AND $text <> '0'";
        }
        $params = [$prefix . 'field' => $field->id];
        if ($equals) {
            $params[$prefix . 'value'] = trim($rule->value);
        }
        $sql = "EXISTS (SELECT 1 FROM {user_info_data} pd WHERE pd.userid = $useralias.id
            AND pd.fieldid = :{$prefix}field AND $match)";
        if ($field->datatype === 'checkbox') {
            $default = trim((string)$field->defaultdata) === '1' ? '1' : '0';
            $matchesdefault = $equals ? $default === trim($rule->value) : $default === '1';
            if ($matchesdefault) {
                $sql = "($sql OR NOT EXISTS (SELECT 1 FROM {user_info_data} missingpd
                    WHERE missingpd.userid = $useralias.id AND missingpd.fieldid = :{$prefix}defaultfield))";
                $params[$prefix . 'defaultfield'] = $field->id;
            }
        }
        return [$sql, $params];
    }

    public static function count_users(int $group): int {
        global $DB, $CFG;
        [$where, $params] = self::sql_for_group($group, 'u', 'targetcount');
        return $DB->count_records_sql("SELECT COUNT(*) FROM {user} u WHERE u.deleted = 0
            AND u.id <> :targetguest AND ($where)", $params + ['targetguest' => $CFG->siteguest]);
    }

    public static function after_config(\core\hook\after_config $hook): void {
        global $CFG, $USER;
        if (CLI_SCRIPT || during_initial_install() || !empty($CFG->upgraderunning)
                || ($CFG->sitepolicyhandler ?? '') !== 'tool_profilepolicy'
                || !isloggedin() || isguestuser() || is_siteadmin()
                || (defined('WS_SERVER') && WS_SERVER)) {
            return;
        }
        api::update_policyagreed($USER);
    }
}
