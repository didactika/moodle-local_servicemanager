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

/**
 * Unit tests for schema manager creation, reading and removal.
 *
 * Updating a schema is covered separately in manager_update_test.
 *
 * @package    local_servicemanager
 * @category   test
 * @author     Eduardo Estrada <me@e2rd0.com>
 * @author     Hector Arrechea
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_servicemanager\schema\manager
 * @covers     \local_servicemanager\schema\importer
 */
final class manager_test extends \advanced_testcase {
    /**
     * Get a valid YAML content for testing.
     *
     * @return string
     */
    private function get_valid_yaml(): string {
        return <<<YAML
meta:
  id: "test.service"
  name: "Test Service"
  version: "1.0.0"
definition:
  functions:
    - core_webservice_get_site_info
YAML;
    }

    /**
     * Test creating a schema from YAML content.
     */
    public function test_create_schema(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $manager = new \local_servicemanager\schema\manager();
        $result = $manager->create_schema_with_token($this->get_valid_yaml());

        $this->assertArrayHasKey('id', $result);
        $this->assertArrayHasKey('token', $result);
        $this->assertNotEmpty($result['token']);

        // Verify database record.
        $schema = $DB->get_record('local_servicemanager_schemas', ['id' => $result['id']]);
        $this->assertNotFalse($schema);
        $this->assertEquals('test.service', $schema->schema_id);
        $this->assertEquals('Test Service', $schema->name);
    }

    /**
     * Schema provisioning emits each core creation and assignment event once.
     */
    public function test_create_schema_emits_core_events(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $manager = new \local_servicemanager\schema\manager();
        $sink = $this->redirectEvents();
        $result = $manager->create_schema($this->get_valid_yaml());
        $events = $sink->get_events();
        $sink->close();

        $schema = $manager->get_schema($result['id']);
        $expectedevents = [
            \core\event\user_created::class => $schema->userid,
            \core\event\role_assigned::class => $schema->roleid,
        ];
        // Moodle 4.0 has no event for a created role.
        if (class_exists('core\\event\\role_created')) {
            $expectedevents['core\\event\\role_created'] = $schema->roleid;
        }
        foreach ($expectedevents as $eventclass => $objectid) {
            $matching = array_values(array_filter($events, static function ($event) use ($eventclass) {
                return $event instanceof $eventclass;
            }));
            $this->assertCount(1, $matching, $eventclass);
            $this->assertEquals($objectid, $matching[0]->objectid);
        }
    }

    /**
     * Test that creating without a token leaves no token behind.
     */
    public function test_create_schema_without_token(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $manager = new \local_servicemanager\schema\manager();
        $result = $manager->create_schema($this->get_valid_yaml());

        $this->assertNull($result['token']);

        $schema = $DB->get_record('local_servicemanager_schemas', ['id' => $result['id']]);
        $this->assertEmpty($schema->tokenid);
    }

    /**
     * Test getting a schema by ID.
     */
    public function test_get_schema(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $manager = new \local_servicemanager\schema\manager();
        $result = $manager->create_schema($this->get_valid_yaml());

        $schema = $manager->get_schema($result['id']);

        $this->assertNotNull($schema);
        $this->assertEquals('test.service', $schema->schema_id);
    }

    /**
     * Test getting all schemas.
     */
    public function test_get_all_schemas(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $manager = new \local_servicemanager\schema\manager();

        // Initially empty.
        $schemas = $manager->get_all_schemas();
        $initialcount = count($schemas);

        // Create a schema.
        $manager->create_schema($this->get_valid_yaml());

        // Should have one more.
        $schemas = $manager->get_all_schemas();
        $this->assertCount($initialcount + 1, $schemas);
    }

    /**
     * Test deleting a schema.
     */
    public function test_delete_schema(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $manager = new \local_servicemanager\schema\manager();
        $result = $manager->create_schema($this->get_valid_yaml());

        $this->assertNotFalse($DB->get_record('local_servicemanager_schemas', ['id' => $result['id']]));

        $manager->delete_schema($result['id']);

        $this->assertFalse($DB->get_record('local_servicemanager_schemas', ['id' => $result['id']]));
    }

    /**
     * Test enabling and disabling a schema.
     */
    public function test_enable_disable_schema(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $manager = new \local_servicemanager\schema\manager();
        $result = $manager->create_schema($this->get_valid_yaml());

        // Initially enabled.
        $schema = $DB->get_record('local_servicemanager_schemas', ['id' => $result['id']]);
        $this->assertEquals(1, $schema->enabled);

        // Disable.
        $manager->set_enabled($result['id'], false);
        $schema = $DB->get_record('local_servicemanager_schemas', ['id' => $result['id']]);
        $this->assertEquals(0, $schema->enabled);

        // Re-enable.
        $manager->set_enabled($result['id'], true);
        $schema = $DB->get_record('local_servicemanager_schemas', ['id' => $result['id']]);
        $this->assertEquals(1, $schema->enabled);
    }

    /**
     * A schema that does not exist is told with the string of the plugin that says so, when it is updated and when its token
     * is made again.
     */
    public function test_a_schema_that_does_not_exist_is_told_with_a_string(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $expected = get_string('schema_not_found', 'local_servicemanager');

        $calls = [
            fn() => (new \local_servicemanager\schema\manager())->update_schema(-1, $this->get_valid_yaml()),
            fn() => (new \local_servicemanager\automation\token_manager())->regenerate_token(-1),
        ];
        foreach ($calls as $call) {
            try {
                $call();
                $this->fail('No exception was thrown');
            } catch (\moodle_exception $e) {
                $this->assertSame('schema_not_found', $e->errorcode);
                $this->assertSame('local_servicemanager', $e->module);
                $this->assertSame($expected, $e->getMessage());
            }
        }
    }

    /**
     * The YAML of a schema with a name line written as given.
     *
     * @param string $nameline What follows "name:".
     * @return string
     */
    private function yaml_named(string $nameline): string {
        return "meta:\n  id: \"import.test\"\n  name: {$nameline}\n  version: \"1.0.0\"\n" .
            "definition:\n  functions:\n    - core_webservice_get_site_info\n";
    }

    /**
     * An import with rename gives the new schema a free name when the one in the file is taken.
     */
    public function test_an_import_with_rename_takes_a_free_name(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        (new \local_servicemanager\schema\manager())->create_schema($this->yaml_named('"Imported one"'));
        $importer = new \local_servicemanager\schema\importer();

        $first = $importer->import_single($this->yaml_named('"Imported one"'), 'rename');
        $second = $importer->import_single($this->yaml_named('Imported one # The same.'), 'rename');

        $this->assertSame([], array_merge($first['errors'], $second['errors']));
        $this->assertSame('Imported one (imported)', $first['items'][0]['name']);
        $this->assertSame('Imported one (imported 2)', $second['items'][0]['name']);
        $this->assertTrue($DB->record_exists('local_servicemanager_schemas', ['name' => 'Imported one (imported 2)']));
    }

    /**
     * An import with rename leaves a free name as it is.
     */
    public function test_an_import_with_rename_keeps_a_free_name(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        (new \local_servicemanager\schema\manager())->create_schema($this->yaml_named('"Original"'));

        $result = (new \local_servicemanager\schema\importer())->import_single($this->yaml_named("'Another'"), 'rename');

        $this->assertSame([], $result['errors']);
        $this->assertSame('Another', $result['items'][0]['name']);
        $this->assertTrue($DB->record_exists('local_servicemanager_schemas', ['name' => 'Another']));
    }

    /**
     * A quoted name with quotes inside and a comment is rewritten as the YAML reads it.
     */
    public function test_an_import_with_rename_rewrites_a_quoted_name(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $yaml = $this->yaml_named('"The \\"CRM\\" link" # Shown to people.');
        (new \local_servicemanager\schema\manager())->create_schema($yaml);

        $result = (new \local_servicemanager\schema\importer())->import_single($yaml, 'rename');

        $this->assertSame([], $result['errors']);
        $this->assertSame('The "CRM" link (imported)', $result['items'][0]['name']);
        $stored = $DB->get_field('local_servicemanager_schemas', 'yaml_content', ['schema_id' => 'import.test.imported']);
        $this->assertStringContainsString('name: "The \\"CRM\\" link (imported)" # Shown to people.', $stored);
    }

    /**
     * An import with rename rewrites an id line that is quoted or not and has a comment, and keeps the rest.
     */
    public function test_an_import_with_rename_rewrites_an_id_line_with_a_comment(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        (new \local_servicemanager\schema\manager())->create_schema($this->yaml_named('"Original"'));
        $importer = new \local_servicemanager\schema\importer();

        foreach (['"' => '', "'" => '1', '' => '2'] as $quote => $suffix) {
            $yaml = str_replace('id: "import.test"', "id: {$quote}import.test{$quote} # Kept.", $this->yaml_named('"Original"'));
            $result = $importer->import_single($yaml, 'rename');

            $this->assertSame([], $result['errors']);
            $newid = 'import.test.imported' . $suffix;
            $stored = $DB->get_field('local_servicemanager_schemas', 'yaml_content', ['schema_id' => $newid]);
            $this->assertStringContainsString("id: {$quote}{$newid}{$quote} # Kept.\n  name:", $stored);
        }
    }

    /**
     * Enabling, disabling and deleting a schema that does not exist say so, which keeps the bulk actions from counting it.
     */
    public function test_a_schema_that_does_not_exist_is_not_changed(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $manager = new \local_servicemanager\schema\manager();

        $this->assertFalse($manager->set_enabled(123456, true));
        $this->assertFalse($manager->set_enabled(123456, false));
        $this->assertFalse($manager->delete_schema(123456));
    }
}
