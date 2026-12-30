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

use local_servicemanager\schema\manager;
use local_servicemanager\schema\validation_store;
use local_servicemanager\task\scheduled_validation_task;

/**
 * Tests for what the nightly validation keeps and sends.
 *
 * @package    local_servicemanager
 * @covers     \local_servicemanager\schema\validation_store
 * @covers     \local_servicemanager\task\scheduled_validation_task
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class nightly_validation_test extends \advanced_testcase {
    /**
     * A schema whose stored definition then asks for a function that does not exist.
     *
     * @return int The schema record id.
     */
    private function broken_schema(): int {
        global $DB;
        $this->setAdminUser();
        $yaml = "meta:\n  id: \"nightly.test\"\n  name: \"Nightly\"\ndefinition:\n  functions:\n" .
            "    - core_webservice_get_site_info\n";
        $id = (new manager())->create_schema($yaml)['id'];
        $DB->set_field('local_servicemanager_schemas', 'yaml_content', $yaml . "    - no_such_function\n", ['id' => $id]);

        return $id;
    }

    /**
     * Run the task and give the subjects of the mails it sent.
     *
     * @return string[] The subjects.
     */
    private function run_task(): array {
        $sink = $this->redirectEmails();
        ob_start();
        (new scheduled_validation_task())->execute();
        ob_end_clean();
        $subjects = array_column($sink->get_messages(), 'subject');
        $sink->close();

        return $subjects;
    }

    /**
     * The result is kept, and a failure is sent when it is new or different, not each night.
     */
    public function test_a_failure_is_sent_once(): void {
        global $DB;
        $this->resetAfterTest();
        $id = $this->broken_schema();

        $first = $this->run_task();
        $second = $this->run_task();
        $yaml = $DB->get_field('local_servicemanager_schemas', 'yaml_content', ['id' => $id]);
        $DB->set_field('local_servicemanager_schemas', 'yaml_content', $yaml . "    - another_missing_one\n", ['id' => $id]);
        $third = $this->run_task();

        $this->assertCount(1, $first);
        $this->assertStringContainsString(get_string('validationreport_subject', 'local_servicemanager'), $first[0]);
        $this->assertCount(0, $second);
        $this->assertCount(1, $third);
        $this->assertCount(2, (new validation_store())->get($id)->errors);
        $this->assertSame([$id => 'errors'], (new validation_store())->worst());
    }

    /**
     * Saving a corrected definition clears the result, and deleting the schema does too.
     */
    public function test_saving_and_deleting_clear_the_result(): void {
        $this->resetAfterTest();
        $id = $this->broken_schema();
        $store = new validation_store();
        $this->run_task();
        $manager = new manager();
        $fixed = str_replace("    - no_such_function\n", '', $manager->get_schema($id)->yaml_content);

        $manager->update_schema($id, $fixed);
        $this->assertNull($store->get($id));

        $store->record($id, ['Broken'], []);
        $manager->delete_schema($id);
        $this->assertNull($store->get($id));
    }

    /**
     * Messages that name an erased address go, and others stay.
     */
    public function test_addresses_are_forgotten(): void {
        $this->resetAfterTest();
        $store = new validation_store();
        $store->record(1, [], ['No user a@x.com', 'No user aa@x.com']);

        $store->forget_addresses(['a@x.com']);

        $this->assertSame(['No user aa@x.com'], $store->get(1)->warnings);
    }
}
