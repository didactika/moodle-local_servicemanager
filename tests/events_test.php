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

use local_servicemanager\automation\token_manager;
use local_servicemanager\schema\history_manager;
use local_servicemanager\schema\importer;
use local_servicemanager\schema\manager;

/**
 * Tests for what the log says of the schemas and their tokens.
 *
 * @package    local_servicemanager
 * @covers     \local_servicemanager\event\schema_event
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class events_test extends \advanced_testcase {
    /**
     * A definition of the schema of the tests.
     *
     * @param string $function One function more, so the content changes.
     * @return string The YAML.
     */
    private static function yaml(string $function = ''): string {
        return "meta:\n  id: \"events.test\"\n  name: \"Events\"\ndefinition:\n  functions:\n" .
            "    - core_webservice_get_site_info\n" . ($function ? "    - {$function}\n" : '');
    }

    /**
     * The names and data of the events of the plugin in a sink, which it empties.
     *
     * @param \phpunit_event_sink $sink The sink.
     * @return array Each as the short class name and the version.
     */
    private function logged(\phpunit_event_sink $sink): array {
        $logged = [];
        foreach ($sink->get_events() as $event) {
            if ($event->component !== 'local_servicemanager') {
                continue;
            }
            $this->assertSame(['schemaid', 'version'], array_keys($event->other));
            $this->assertSame('events.test', $event->other['schemaid']);
            $logged[] = substr(strrchr(get_class($event), '\\'), 1) . ' ' . $event->other['version'];
        }
        $sink->clear();

        return $logged;
    }

    /**
     * Each real change is logged once, by whoever made it, and what changes nothing is not.
     */
    public function test_each_real_change_is_logged_once(): void {
        global $DB, $USER;
        $this->resetAfterTest();
        $this->setAdminUser();
        $manager = new manager();
        $sink = $this->redirectEvents();

        $id = $manager->create_schema_with_token(self::yaml())['id'];
        $this->assertSame(['schema_created 1.0.0', 'token_created 1.0.0'], $this->logged($sink));

        $manager->update_schema($id, self::yaml('core_user_get_users'));
        $this->assertSame(['schema_updated 1.0.1'], $this->logged($sink));
        $stored = $manager->get_schema($id)->yaml_content;
        $manager->update_schema($id, $stored);
        $this->assertSame([], $this->logged($sink));

        $manager->set_enabled($id, false);
        $manager->set_enabled($id, false);
        $manager->set_enabled($id, true);
        $this->assertSame(['schema_disabled 1.0.1', 'schema_enabled 1.0.1'], $this->logged($sink));

        $first = $DB->get_record('local_servicemanager_history', ['schemaid' => $id, 'version' => '1.0.0']);
        (new history_manager())->rollback($id, $first->id);
        $this->assertSame(['schema_restored 1.0.0'], $this->logged($sink));

        (new token_manager())->regenerate_token($id);
        $this->assertSame(['token_replaced 1.0.0'], $this->logged($sink));

        $manager->delete_schema($id);
        $events = $sink->get_events();
        $this->assertEquals($USER->id, end($events)->userid);
        $this->assertContains('schema_deleted 1.0.0', $this->logged($sink));
    }

    /**
     * Importing logs the same events.
     */
    public function test_importing_logs_the_creation(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $sink = $this->redirectEvents();

        (new importer())->import_single(self::yaml(), 'skip');

        $this->assertSame(['schema_created 1.0.0'], $this->logged($sink));
    }

    /**
     * A service disabled in the administration of Moodle logs the change once, without the observer coming back to it.
     */
    public function test_following_the_service_logs_once(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $manager = new manager();
        $id = $manager->create_schema(self::yaml())['id'];
        $DB->set_field('external_services', 'enabled', 0, ['id' => $manager->get_schema($id)->serviceid]);
        $sink = $this->redirectEvents();

        $manager->adopt_service_state($manager->get_schema($id));
        $manager->adopt_service_state($manager->get_schema($id));

        $this->assertSame(['schema_disabled 1.0.0'], $this->logged($sink));
    }
}
