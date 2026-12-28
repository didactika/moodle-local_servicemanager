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
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Example data of the documentation captures: two accounts, a role and four schemas with their service users, roles,
 * external services, versions and health checks, all with invented names. It can run again: what exists is left as it
 * is. The option --remove deletes the example data. No token is printed.
 *
 * @package    local_servicemanager
 * @copyright  2026 Didactika.org
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../../config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->libdir . '/testing/generator/lib.php');
require_once($CFG->dirroot . '/user/lib.php');

[$options] = cli_get_params(['remove' => false]);

\core\session\manager::set_user(get_admin());

$system = context_system::instance();
$people = [
    'svadmin' => ['Marina', 'Solbes'],
    'svauditor' => ['Bruno', 'Cifuentes'],
];
$manager = new \local_servicemanager\schema\manager();

if ($options['remove']) {
    foreach (['sv.library', 'sv.admissions', 'sv.progress', 'sv.portal'] as $schemaid) {
        if ($schema = $manager->get_schema_by_schema_id($schemaid)) {
            $manager->delete_schema((int) $schema->id);
        }
    }
    foreach (array_keys($people) as $username) {
        if ($user = $DB->get_record('user', ['username' => $username, 'deleted' => 0])) {
            delete_user($user);
        }
    }
    if ($roleid = $DB->get_field('role', 'id', ['shortname' => 'svsiteadmin'])) {
        delete_role($roleid);
    }
    cli_writeln('Example data removed.');
    exit(0);
}

$password = getenv('DOCS_PASSWORD');
if (!$password) {
    cli_error('Set DOCS_PASSWORD with the password of the example accounts.');
}

$generator = new testing_data_generator();
$ids = [];
foreach ($people as $username => [$firstname, $lastname]) {
    $user = $DB->get_record('user', ['username' => $username, 'deleted' => 0]);
    if (!$user) {
        $user = $generator->create_user([
            'username' => $username,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $username . '@example.com',
            'password' => $password,
        ]);
    }
    update_internal_user_password($user, $password);
    $ids[$username] = (int) $user->id;
}

$siteadmin = (int) $DB->get_field('role', 'id', ['shortname' => 'svsiteadmin']);
if (!$siteadmin) {
    $siteadmin = create_role('Documentation site administrator (Service Manager)', 'svsiteadmin', '');
    set_role_contextlevels($siteadmin, [CONTEXT_SYSTEM]);
}
foreach (['moodle/site:config', 'local/servicemanager:view', 'local/servicemanager:manage'] as $capability) {
    assign_capability($capability, CAP_ALLOW, $siteadmin, $system->id, true);
}
role_assign($siteadmin, $ids['svadmin'], $system->id);

\core\session\manager::set_user($DB->get_record('user', ['id' => $ids['svadmin']], '*', MUST_EXIST));

/**
 * The YAML of one example schema.
 *
 * @param array $lines Lines of the file.
 * @return string The file.
 */
function local_servicemanager_docs_yaml(array $lines): string {
    return implode("\n", $lines) . "\n";
}

$admissions = [
    'meta:',
    '  id: "sv.admissions"',
    '  name: "Admissions CRM"',
    '  version: "1.0.0"',
    '  maintainer: "Admissions office"',
    '  description: "Creates the accounts of admitted applicants and enrols them."',
    'definition:',
    '  functions:',
    '    - core_user_create_users',
    '    - core_user_get_users_by_field',
    '    - enrol_manual_enrol_users',
];
$admissionsrole = [
    'role:',
    '  context_levels:',
    '    - category',
    '    - course',
    '  permissions:',
    '    prohibit:',
    '      - moodle/site:config',
    '  allow_assign:',
    '    - student',
    '  allow_view:',
    '    - student',
    '    - teacher',
];

$schemas = [
    'sv.library' => [
        'token' => true,
        'versions' => [local_servicemanager_docs_yaml([
            'meta:',
            '  id: "sv.library"',
            '  name: "Library catalogue"',
            '  version: "1.0.0"',
            '  maintainer: "Library services"',
            '  description: "Reads courses and their contents to build the reading lists."',
            'definition:',
            '  functions:',
            '    - core_course_get_courses',
            '    - core_course_get_contents',
            '    - core_user_get_users_by_field',
            '    - name: mod_forum_get_forums_by_courses',
            '      critical: false',
        ])],
    ],
    'sv.admissions' => [
        'token' => true,
        'versions' => [
            local_servicemanager_docs_yaml($admissions),
            local_servicemanager_docs_yaml(array_merge($admissions, [
                '    - core_role_assign_roles',
                '  extra_capabilities:',
                '    - moodle/user:viewdetails',
            ], $admissionsrole)),
            local_servicemanager_docs_yaml(array_merge(
                array_map(
                    static fn(string $line): string => str_replace('"Admissions office"', '"Registry"', $line),
                    $admissions
                ),
                [
                    '    - core_role_assign_roles',
                    '    - core_course_get_courses_by_field',
                    '  extra_capabilities:',
                    '    - moodle/user:viewdetails',
                    '    - moodle/user:viewhiddendetails',
                    '  additional_users:',
                    '    - svauditor@example.com',
                ],
                $admissionsrole
            )),
        ],
    ],
    'sv.progress' => [
        'token' => false,
        'versions' => [local_servicemanager_docs_yaml([
            'meta:',
            '  id: "sv.progress"',
            '  name: "Progress reports"',
            '  version: "1.0.0"',
            '  description: "Collects completion and grades for the tutoring reports."',
            'requirements:',
            '  plugins:',
            '    - local_attendancebridge',
            'definition:',
            '  functions:',
            '    - core_completion_get_activities_completion_status',
            '    - gradereport_user_get_grade_items',
            '    - name: local_attendancebridge_get_sessions',
            '      critical: false',
        ])],
    ],
    'sv.portal' => [
        'token' => false,
        'disabled' => true,
        'versions' => [local_servicemanager_docs_yaml([
            'meta:',
            '  id: "sv.portal"',
            '  name: "Student portal (old)"',
            '  version: "1.0.0"',
            '  description: "Kept while the old portal is retired."',
            'definition:',
            '  functions:',
            '    - core_enrol_get_users_courses',
            '    - core_calendar_get_action_events_by_timesort',
        ])],
    ],
];

$inspector = new \local_servicemanager\health\inspector();
foreach ($schemas as $schemaid => $example) {
    if ($manager->get_schema_by_schema_id($schemaid)) {
        continue;
    }
    $yaml = array_shift($example['versions']);
    $result = $example['token'] ? $manager->create_schema_with_token($yaml) : $manager->create_schema($yaml);
    $id = (int) $result['id'];
    foreach ($example['versions'] as $next) {
        $manager->update_schema($id, preg_replace('/^  version:.*\R/m', '', $next));
    }
    if (!empty($example['disabled'])) {
        $manager->set_enabled($id, false);
        continue;
    }
    $check = $inspector->inspect($manager->get_schema($id));
    $manager->update_status($id, $check['status']);
    foreach ([2, 1, 0] as $daysago) {
        $DB->insert_record('local_servicemanager_logs', (object) [
            'schemaid' => $id,
            'status' => $check['status'],
            'message' => $check['message'],
            'details' => json_encode($check['details']),
            'timecreated' => time() - $daysago * DAYSECS,
        ]);
    }
}

cli_writeln('Example data ready.');
