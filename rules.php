<?php
// This file is part of Moodle - https://moodle.org/
// Moodle is free software under the GNU GPL v3 or later.
/**
 * Manage named profile rules without a fixed audience count.
 * @package tool_profilepolicy
 * @copyright 2026 Andreas Giesen
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
require(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/adminlib.php');
$id = optional_param('id', 0, PARAM_INT);
$action = optional_param('action', '', PARAM_ALPHA);
$confirm = optional_param('confirm', 0, PARAM_BOOL);
$base = new moodle_url('/admin/tool/profilepolicy/rules.php');
$pageparams = [];
if ($action !== '') {
    $pageparams['action'] = $action;
}
if ($id) {
    $pageparams['id'] = $id;
}
admin_externalpage_setup('tool_profilepolicy_managerules', '', $pageparams, $base);
require_capability('moodle/site:config', context_system::instance());
if (in_array($action, ['add', 'edit', 'delete'], true)) {
    $parentnode = $PAGE->settingsnav->find('tool_profilepolicy_managerules', navigation_node::TYPE_SETTING);
    if ($parentnode) {
        $parentnode->mainnavonly = true;
    }
    $PAGE->navbar->add(get_string('pluginname', 'tool_profilepolicy'), $base);
    $title = $action === 'delete' ? get_string('delete')
        : get_string($action === 'edit' ? 'editrule' : 'addrule', 'tool_profilepolicy');
    $PAGE->navbar->add($title);
}
$rows = \tool_profilepolicy\rules::all();
if ($id && !isset($rows[$id])) {
    throw new moodle_exception('missingrule', 'tool_profilepolicy', '', $id);
}
if ($action === 'delete') {
    if (!$id || \tool_profilepolicy\rules::referenced($id)) {
        throw new moodle_exception('rulereferenced', 'tool_profilepolicy', $base);
    }
    if ($confirm && data_submitted()) {
        require_sesskey();
        \tool_profilepolicy\rules::delete($id);
        redirect($base, get_string('ruledeleted', 'tool_profilepolicy'));
    }
    echo $OUTPUT->header();
    echo $OUTPUT->confirm(get_string('ruledeleteconfirm', 'tool_profilepolicy', s($rows[$id]->name)),
        new single_button(new moodle_url($base, ['id' => $id, 'action' => 'delete', 'confirm' => 1]),
            get_string('delete'), 'post'), $base);
    echo $OUTPUT->footer();
    exit;
}
if ($action === 'edit' || $action === 'add') {
    $form = new \tool_profilepolicy\form\rule(new moodle_url($base, ['action' => $action, 'id' => $id]));
    if ($id) {
        $form->set_data($rows[$id]);
    }
    if ($form->is_cancelled()) {
        redirect($base);
    }
    if ($data = $form->get_data()) {
        \tool_profilepolicy\rules::save($data, $id);
        redirect($base, get_string('rulesaved', 'tool_profilepolicy'));
    }
    echo $OUTPUT->header();
    echo $OUTPUT->heading(get_string($id ? 'editrule' : 'addrule', 'tool_profilepolicy'), 2, 'mb-4');
    $form->display();
    echo $OUTPUT->footer();
    exit;
}
echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('managerules', 'tool_profilepolicy'), 2, 'mb-4');
echo html_writer::div($OUTPUT->render(new single_button(new moodle_url($base, ['action' => 'add']),
    get_string('addrule', 'tool_profilepolicy'), 'get', single_button::BUTTON_PRIMARY))
    . \tool_profilepolicy\local\admin_help::icon('rules'), 'd-flex align-items-center gap-2 mb-3');
$table = new html_table();
$table->head = [get_string('rulename', 'tool_profilepolicy'), get_string('rulefield', 'tool_profilepolicy'),
    get_string('rulemode', 'tool_profilepolicy'), get_string('actions')];
foreach ($rows as $rule) {
    $actions = html_writer::link(new moodle_url($base, ['action' => 'edit', 'id' => $rule->id]), get_string('edit'));
    if (!\tool_profilepolicy\rules::referenced($rule->id)) {
        $actions .= ' · ' . html_writer::link(new moodle_url($base, ['action' => 'delete', 'id' => $rule->id]), get_string('delete'));
    }
    $condition = \tool_profilepolicy\rules::condition_label($rule);
    $table->data[] = [s($rule->name), s($rule->field), $condition, $actions];
}
echo html_writer::table($table);
echo html_writer::tag('p', get_string('ruleshelp', 'tool_profilepolicy'), ['class' => 'text-muted mt-4']);
echo $OUTPUT->footer();
