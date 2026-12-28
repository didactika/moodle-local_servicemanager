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

namespace local_servicemanager;

use local_servicemanager\notification\manager;

/**
 * Tests for the mails that the plugin sends.
 *
 * @package    local_servicemanager
 * @covers     \local_servicemanager\notification\manager
 * @covers     \local_servicemanager\task\health_check
 * @author     Eduardo Estrada <me@e2rd0.com>
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class notification_manager_test extends \advanced_testcase {
    /**
     * The daily report is titled with the short name of the site and nothing else of a particular organisation.
     */
    public function test_the_daily_report_is_titled_with_the_site(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user(['email' => 'ops@example.com']);
        set_config('notification_emails', $user->email, 'local_servicemanager');
        set_config('notify_admins', 0, 'local_servicemanager');
        $sink = $this->redirectEmails();

        (new manager())->send_daily_report([]);

        $messages = $sink->get_messages();
        $sink->close();
        $this->assertCount(1, $messages);
        $this->assertSame(get_site()->shortname . ': Web service schema health report', $messages[0]->subject);
    }

    /**
     * Every configured address gets the report once, whether its account is active, suspended, deleted or there is none.
     */
    public function test_every_configured_address_gets_the_report_once(): void {
        global $DB;
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $generator->create_user(['email' => 'suspended@example.com', 'suspended' => 1]);
        $deleted = $generator->create_user(['email' => 'gone@example.com']);
        $DB->set_field('user', 'deleted', 1, ['id' => $deleted->id]);
        $generator->create_user(['email' => 'ops@example.com']);
        $generator->create_user(['email' => 'ops@example.com']);
        set_config(
            'notification_emails',
            'suspended@example.com, gone@example.com, ops@example.com, outside@example.com',
            'local_servicemanager'
        );
        set_config('notify_admins', 0, 'local_servicemanager');
        $sink = $this->redirectEmails();

        (new manager())->send_daily_report([]);

        $recipients = array_column($sink->get_messages(), 'to');
        $sink->close();
        sort($recipients);
        $this->assertSame(['gone@example.com', 'ops@example.com', 'outside@example.com', 'suspended@example.com'], $recipients);
    }

    /**
     * Each notification level mails the report for the results it asks for, and an unset level works as warning.
     */
    public function test_the_notification_level_says_when_the_report_is_sent(): void {
        $this->resetAfterTest();
        set_config('notification_emails', 'outside@example.com', 'local_servicemanager');
        set_config('notify_admins', 0, 'local_servicemanager');
        $report = new \ReflectionMethod(task\health_check::class, 'report');
        $report->setAccessible(true);
        $issue = static fn(string $status): array => [
            'schema' => (object) ['id' => 1, 'name' => ucfirst($status) . ' one', 'schema_id' => $status . '.one'],
            'result' => ['status' => $status, 'message' => 'Something is wrong'],
        ];
        $runs = [
            'none' => [],
            'warning' => [$issue('warning')],
            'critical' => [$issue('warning'), $issue('critical')],
        ];
        $expected = [
            'all' => ['none' => 1, 'warning' => 1, 'critical' => 1],
            'warning' => ['none' => 0, 'warning' => 1, 'critical' => 1],
            'critical' => ['none' => 0, 'warning' => 0, 'critical' => 1],
            '' => ['none' => 0, 'warning' => 1, 'critical' => 1],
        ];

        foreach ($expected as $level => $counts) {
            if ($level === '') {
                unset_config('notification_level', 'local_servicemanager');
            } else {
                set_config('notification_level', $level, 'local_servicemanager');
            }
            foreach ($counts as $run => $count) {
                $sink = $this->redirectEmails();
                $report->invoke(new task\health_check(), $runs[$run], []);
                $messages = $sink->get_messages();
                $sink->close();
                $this->assertCount($count, $messages, "Level '{$level}' with {$run}");
            }
        }
    }
}
