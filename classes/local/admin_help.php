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

namespace tool_profilepolicy\local;

defined('MOODLE_INTERNAL') || die();

/**
 * Capability-filtered administration help using the shared standalone panel.
 *
 * @package tool_profilepolicy
 * @copyright 2026 Andreas Giesen
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class admin_help {
    /** @var string[] Topics authorised for the current page and actor. */
    private static array $topics = [];

    /**
     * Register assets only on this plugin's administration pages, before header output.
     *
     * @param \core\hook\output\before_http_headers $hook Output hook
     */
    public static function prepare(\core\hook\output\before_http_headers $hook): void {
        global $PAGE;
        if (self::$topics || (defined('CLI_SCRIPT') && CLI_SCRIPT) || !isloggedin() || isguestuser()) {
            return;
        }
        $pages = ['rules.php', 'managedocs.php', 'editpolicydoc.php', 'acceptances.php', 'user.php'];
        $paths = array_map(static fn($page) => (new \moodle_url('/admin/tool/profilepolicy/' . $page))->get_path(), $pages);
        if (!in_array($PAGE->url->get_path(), $paths, true)) {
            return;
        }
        $context = \context_system::instance();
        $configure = has_capability('moodle/site:config', $context);
        $manage = has_capability('tool/profilepolicy:managedocs', $context);
        $view = has_capability('tool/profilepolicy:viewacceptances', $context);
        if (!$configure && !$manage && !$view) {
            return;
        }
        self::$topics = ['overview'];
        if ($configure) {
            self::$topics[] = 'rules';
        }
        if ($manage) {
            self::$topics[] = 'documents';
        }
        if ($manage || $view) {
            self::$topics[] = 'evidence';
        }
        $PAGE->add_body_class('tool-profilepolicy-admin-help-page');
        $PAGE->requires->css(new \moodle_url('/admin/tool/profilepolicy/styles/admin_help.css', [
            'rev' => get_config('tool_profilepolicy', 'version'), 'theme' => theme_get_revision(),
        ]));
        $PAGE->requires->js_call_amd('tool_profilepolicy/admin_help_form', 'init');
        $PAGE->requires->js_call_amd('tool_profilepolicy/admin_help', 'init', [[
            'topic' => optional_param('profilepolicyhelp', '', PARAM_ALPHA),
        ]]);
    }

    /**
     * Native information popover linking to its exact extended topic.
     *
     * @param string $topic Topic identifier
     * @return string
     */
    public static function icon(string $topic): string {
        global $PAGE;
        if ((defined('CLI_SCRIPT') && CLI_SCRIPT)) {
            return '';
        }
        if (!in_array($topic, ['overview', 'rules', 'documents', 'evidence'], true)) {
            throw new \coding_exception('Unknown profile policy help topic.');
        }
        $url = new \moodle_url($PAGE->url, ['profilepolicyhelp' => $topic]);
        $icon = new \help_icon('adminhelp_' . $topic, 'tool_profilepolicy', $url->out(false));
        $renderer = $PAGE->get_renderer('core');
        $data = (array)$icon->export_for_template($renderer);
        $data['completedoclink'] = \html_writer::link($url, get_string('adminhelpmore', 'tool_profilepolicy'));
        $data['infoicon'] = 'i/circleinfo';
        return $renderer->render_from_template('tool_profilepolicy/settings_help_icon', $data);
    }

    /**
     * Always accessible in the native Topnav user area on eligible pages.
     *
     * @param \renderer_base $renderer Native renderer
     * @return string
     */
    public static function navbar(\renderer_base $renderer): string {
        if (!self::$topics) {
            return '';
        }
        return \html_writer::tag('button', $renderer->pix_icon('i/circleinfo', ''), [
            'type' => 'button', 'class' => 'nav-link icon-no-margin tool-profilepolicy-help-navbar',
            'data-profilepolicy-help-open' => '1', 'aria-controls' => 'tool-profilepolicy-context-help',
            'aria-expanded' => 'false', 'aria-label' => get_string('adminhelp', 'tool_profilepolicy'),
            'title' => get_string('adminhelp', 'tool_profilepolicy'),
        ]);
    }

    /**
     * Append the same panel for Topnav and inline topic links.
     *
     * @param \core\hook\output\before_standard_footer_html_generation $hook Footer hook
     */
    public static function footer(\core\hook\output\before_standard_footer_html_generation $hook): void {
        global $PAGE;
        if (!self::$topics) {
            return;
        }
        $options = '';
        $articles = '';
        foreach (self::$topics as $topic) {
            $title = get_string('adminhelp_' . $topic, 'tool_profilepolicy');
            $options .= \html_writer::tag('option', $title, ['value' => $topic]);
            $articles .= \html_writer::tag('article', \html_writer::tag('h3', $title, [
                'class' => 'h5', 'tabindex' => '-1',
            ]) . get_string('adminhelp_' . $topic . '_article', 'tool_profilepolicy'), [
                'data-profilepolicy-help-article' => $topic, 'hidden' => 'hidden',
            ]);
        }
        $selector = \html_writer::tag('label', get_string('adminhelptopics', 'tool_profilepolicy'), [
            'for' => 'tool-profilepolicy-help-topic', 'class' => 'form-label',
        ]) . \html_writer::tag('select', $options, [
            'id' => 'tool-profilepolicy-help-topic', 'class' => 'form-select',
        ]);
        $brand = \html_writer::tag('span', \html_writer::empty_tag('img', [
            'src' => $PAGE->get_renderer('core')->image_url('helpbrand', 'tool_profilepolicy')->out(false),
            'alt' => '', 'width' => 25, 'height' => 24,
        ]), ['class' => 'tool-profilepolicy-help-brand', 'role' => 'img', 'aria-label' => '108design']);
        $close = \html_writer::tag('button', '<svg class="design108-panel-close-icon" viewBox="0 0 16 16"'
            . ' width="16" height="16" aria-hidden="true" focusable="false"'
            . ' fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M3 3l10 10M13 3L3 13"/></svg>', [
            'type' => 'button', 'class' => 'btn btn-secondary btn-sm tool-profilepolicy-help-close',
            'aria-label' => get_string('closebuttontitle'), 'data-profilepolicy-help-close' => '1',
        ]);
        $heading = \html_writer::tag('h2', get_string('adminhelp', 'tool_profilepolicy'), [
            'id' => 'tool-profilepolicy-context-help-title', 'class' => 'visually-hidden', 'tabindex' => '-1',
        ]);
        $header = \html_writer::tag('header', $heading
            . \html_writer::div($selector, 'tool-profilepolicy-help-choices') . $brand . $close, [
                'class' => 'tool-profilepolicy-help-header tool-profilepolicy-help-header-branded',
            ]);
        $hook->add_html(\html_writer::tag('aside', $header
            . \html_writer::div($articles, 'tool-profilepolicy-help-content', ['tabindex' => '0']), [
                'id' => 'tool-profilepolicy-context-help', 'class' => 'tool-profilepolicy-context-help',
                'aria-labelledby' => 'tool-profilepolicy-context-help-title', 'hidden' => 'hidden',
                'data-profilepolicy-help-url' => $PAGE->url->out(false),
            ]));
    }
}
