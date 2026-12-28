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
 * Compare versions page for schemas.
 *
 * @package    local_servicemanager
 * @author     Eduardo Estrada <me@e2rd0.com>
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 **/

require_once(__DIR__ . '/../../../config.php');

require_login();
\local_servicemanager\local\access::require_view(context_system::instance());

$id = required_param('id', PARAM_INT); // Schema ID.
$v1 = optional_param('v1', 0, PARAM_INT); // History ID 1.
$v2 = optional_param('v2', 0, PARAM_INT); // History ID 2.
$compare = optional_param_array('compare', [], PARAM_INT);

// Handle checkbox array selection.
if (empty($v1) && empty($v2) && !empty($compare) && count($compare) >= 2) {
    sort($compare); // Sort IDs ascending (older first).
    $v1 = $compare[0];
    $v2 = $compare[1];
}

// Ensure we have two versions to compare.
if (empty($v1) || empty($v2)) {
    throw new \moodle_exception('missingparam', 'error', '', 'v1, v2 or compare[]');
}

$manager = new \local_servicemanager\schema\manager();
$historymanager = new \local_servicemanager\schema\history_manager();

$schema = $manager->get_schema($id);
if (!$schema) {
    throw new \moodle_exception('schema_not_found', 'local_servicemanager');
}
$historymanager->require_version($id, $v1);
$historymanager->require_version($id, $v2);

$urlparams = ['id' => $id, 'v1' => $v1, 'v2' => $v2];
$PAGE->set_url(new moodle_url('/local/servicemanager/pages/compare.php', $urlparams));
$PAGE->set_context(context_system::instance());
$PAGE->set_title($schema->name . ': ' . get_string('compare_versions', 'local_servicemanager'));
$PAGE->set_heading($schema->name);
$PAGE->set_pagelayout('admin');

// Navigation.
$PAGE->navbar->add(get_string('pluginname', 'local_servicemanager'), new moodle_url('/local/servicemanager/pages/dashboard.php'));
$PAGE->navbar->add($schema->name, new moodle_url('/local/servicemanager/pages/view.php', ['id' => $id]));
$PAGE->navbar->add(
    get_string('version_history', 'local_servicemanager'),
    new moodle_url('/local/servicemanager/pages/history.php', ['id' => $id])
);
$PAGE->navbar->add(get_string('compare_versions', 'local_servicemanager'));

echo $OUTPUT->header();

echo \local_servicemanager\output\page_drawer::render(
    'compare_page',
    new \local_servicemanager\output\compare_page($id, $v1, $v2)
);

echo $OUTPUT->footer();
