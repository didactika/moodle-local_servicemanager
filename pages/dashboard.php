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
 * Dashboard page for Web Service Manager
 *
 * @package    local_servicemanager
 * @author     Eduardo Estrada <me@e2rd0.com>
 * @author     Hector Arrechea
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../config.php');

require_login();
$context = context_system::instance();
if (!has_capability('local/servicemanager:manage', $context)) {
    require_capability('local/servicemanager:view', $context);
}

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/servicemanager/pages/dashboard.php'));
$PAGE->set_title(get_string('dashboard', 'local_servicemanager'));
$PAGE->set_heading(get_string('pluginname', 'local_servicemanager'));
$PAGE->set_pagelayout('admin');

echo $OUTPUT->header();
echo \local_servicemanager\output\react_page::render(
    new \local_servicemanager\output\dashboard_page(),
    'list'
);
echo $OUTPUT->footer();
