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

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use local_servicemanager\privacy\provider;
use local_servicemanager\schema\manager;

/**
 * Tests for the personal data of the addresses that the schemas list as additional users.
 *
 * @package    local_servicemanager
 * @covers     \local_servicemanager\privacy\provider
 * @author     Hector Arrechea
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class privacy_provider_test extends \core_privacy\tests\provider_testcase {
    /**
     * A user whose address a schema lists, written in another case.
     *
     * @return array The user and the schema record id.
     */
    private function listed_user(): array {
        $this->setAdminUser();
        $user = $this->getDataGenerator()->create_user(['email' => 'listed@example.com']);
        $yaml = "meta:\n  id: \"privacy.test\"\n  name: \"Privacy\"\n  version: \"1.0.0\"\n" .
            "definition:\n  functions:\n    - core_webservice_get_site_info\n" .
            "  additional_users:\n    - Listed@Example.com\n";
        return [$user, (new manager())->create_schema($yaml)['id']];
    }

    /**
     * The definitions are declared in both tables.
     */
    public function test_the_definitions_are_declared(): void {
        $items = provider::get_metadata(new collection('local_servicemanager'))->get_collection();

        $this->assertCount(3, $items);
        $fields = array_merge(...array_map(static fn($item): array => array_keys($item->get_privacy_fields()), $items));
        $this->assertContains('yaml_content', $fields);
        $this->assertContains('warnings', $fields);
    }

    /**
     * A listed user is found in the system context.
     */
    public function test_a_listed_user_has_data(): void {
        $this->resetAfterTest();
        [$user] = $this->listed_user();
        $context = \context_system::instance();

        $contexts = provider::get_contexts_for_userid($user->id)->get_contextids();
        $userlist = new userlist($context, 'local_servicemanager');
        provider::get_users_in_context($userlist);

        $this->assertEquals([$context->id], $contexts);
        $this->assertContains((int) $user->id, array_map('intval', $userlist->get_userids()));
    }

    /**
     * The export names the schema and its versions, and deleting takes the address out of both and the person off the
     * service.
     */
    public function test_the_listing_is_exported_and_deleted(): void {
        global $DB;
        $this->resetAfterTest();
        [$user, $id] = $this->listed_user();
        $context = \context_system::instance();
        $approved = new approved_contextlist($user, 'local_servicemanager', [$context->id]);
        $schema = $DB->get_record('local_servicemanager_schemas', ['id' => $id], '*', MUST_EXIST);
        $authorised = ['externalserviceid' => $schema->serviceid, 'userid' => $user->id];
        $this->assertTrue($DB->record_exists('external_services_users', $authorised));

        provider::export_user_data($approved);
        $data = writer::with_context($context)->get_data(
            [get_string('privacy:additionalusers', 'local_servicemanager')]
        );
        provider::delete_data_for_user($approved);

        $this->assertSame('privacy.test', $data->schemas[0]->schema_id);
        $this->assertSame(['1.0.0'], $data->schemas[0]->versions);
        $this->assert_definitions_hold($id, "  additional_users: []\n");
        $this->assertFalse($DB->record_exists('external_services_users', $authorised));
        $this->assertTrue($DB->record_exists('external_services_users', [
            'externalserviceid' => $schema->serviceid,
            'userid' => $schema->userid,
        ]));
        $this->assertFalse(provider::get_contexts_for_userid($user->id)->count() > 0);
    }

    /**
     * Deleting for some users keeps the addresses of the others and the rest of the definition as written.
     */
    public function test_deleting_keeps_the_rest_of_the_definition(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $gone = $this->getDataGenerator()->create_user(['email' => 'gone@example.com']);
        $stays = $this->getDataGenerator()->create_user(['email' => 'stays@example.com']);
        $head = "# Kept.\nmeta:\n  id: \"privacy.keep\"\n  name: \"Keep\"\n  version: \"1.0.0\"\n" .
            "definition:\n  functions:\n    - core_webservice_get_site_info # Kept too.\n  additional_users:\n";
        $id = (new manager())->create_schema($head . "    - \"GONE@example.com\" # Someone.\n    - stays@example.com\n")['id'];
        $userlist = new \core_privacy\local\request\approved_userlist(
            \context_system::instance(),
            'local_servicemanager',
            [$gone->id]
        );
        provider::delete_data_for_users($userlist);

        $this->assertSame(
            $head . "    - stays@example.com\n",
            $DB->get_field('local_servicemanager_schemas', 'yaml_content', ['id' => $id])
        );
        $serviceid = $DB->get_field('local_servicemanager_schemas', 'serviceid', ['id' => $id]);
        $this->assertFalse($DB->record_exists('external_services_users', [
            'externalserviceid' => $serviceid,
            'userid' => $gone->id,
        ]));
        $this->assertTrue($DB->record_exists('external_services_users', [
            'externalserviceid' => $serviceid,
            'userid' => $stays->id,
        ]));
    }

    /**
     * Deleting for everyone empties every list, and the schema still restores its versions and passes its checks.
     */
    public function test_deleting_for_all_users_empties_every_list(): void {
        global $DB;
        $this->resetAfterTest();
        [, $id] = $this->listed_user();

        provider::delete_data_for_all_users_in_context(\context_system::instance());

        $this->assert_definitions_hold($id, "  additional_users: []\n");
        $schema = (new manager())->get_schema($id);
        $this->assertSame('healthy', (new \local_servicemanager\health\inspector())->inspect($schema)['status']);
        $version = $DB->get_record('local_servicemanager_history', ['schemaid' => $id], '*', MUST_EXIST);
        $this->assertTrue((new \local_servicemanager\schema\history_manager())->rollback($id, $version->id));
        $this->assertSame(1, $DB->count_records('local_servicemanager_history', ['schemaid' => $id]));
    }

    /**
     * The ways of deleting the data of one or some people.
     *
     * @return array[]
     */
    public static function deletion_provider(): array {
        return ['one user' => [false], 'a list of users' => [true]];
    }

    /**
     * Deleting the data of the account of the service leaves a schema that is still updated and restored.
     *
     * @dataProvider deletion_provider
     * @param bool $aslist Whether the account is deleted as one of a list of users.
     */
    public function test_deleting_the_service_account_keeps_the_schema_usable(bool $aslist): void {
        global $DB;
        $this->resetAfterTest();
        [, $id] = $this->listed_user();
        $userid = (int) $DB->get_field('local_servicemanager_schemas', 'userid', ['id' => $id]);
        $context = \context_system::instance();

        if ($aslist) {
            provider::delete_data_for_users(new \core_privacy\local\request\approved_userlist(
                $context,
                'local_servicemanager',
                [$userid]
            ));
        } else {
            $account = \core_user::get_user($userid);
            provider::delete_data_for_user(new approved_contextlist($account, 'local_servicemanager', [$context->id]));
        }

        $this->assertSame($userid, (int) $DB->get_field('local_servicemanager_schemas', 'userid', ['id' => $id]));
        $version = $DB->get_record('local_servicemanager_history', ['schemaid' => $id], '*', MUST_EXIST);
        $yaml = str_replace('Privacy', 'Privacy renamed', $version->yaml_content);
        (new manager())->update_schema($id, $yaml);
        $this->assertTrue((new \local_servicemanager\schema\history_manager())->rollback($id, $version->id));
    }

    /**
     * A definition that cannot be read is left as it is, and the others are still rewritten.
     */
    public function test_an_unreadable_definition_is_not_rewritten(): void {
        global $DB;
        $this->resetAfterTest();
        [$user, $id] = $this->listed_user();
        $broken = "meta: [unclosed\n  - listed@example.com\n";
        $DB->set_field('local_servicemanager_history', 'yaml_content', $broken, ['schemaid' => $id]);
        $context = \context_system::instance();

        provider::delete_data_for_user(new approved_contextlist($user, 'local_servicemanager', [$context->id]));

        $current = $DB->get_field('local_servicemanager_schemas', 'yaml_content', ['id' => $id]);
        $this->assertStringNotContainsStringIgnoringCase('listed@example.com', $current);
        if (function_exists('yaml_parse')) {
            $this->assertDebuggingCalled();
            $this->assertSame($broken, $DB->get_field('local_servicemanager_history', 'yaml_content', ['schemaid' => $id]));
        }
    }

    /**
     * Assert that the schema and its versions hold a text, lack the address and have the hash of what they hold.
     *
     * @param int $id The schema record id.
     * @param string $expected What the definitions hold.
     */
    private function assert_definitions_hold(int $id, string $expected): void {
        global $DB;

        $records = [
            $DB->get_record('local_servicemanager_schemas', ['id' => $id], '*', MUST_EXIST),
            $DB->get_record('local_servicemanager_history', ['schemaid' => $id], '*', MUST_EXIST),
        ];
        foreach ($records as $record) {
            $this->assertStringContainsString($expected, $record->yaml_content);
            $this->assertStringNotContainsStringIgnoringCase('listed@example.com', $record->yaml_content);
            $this->assertSame(hash('sha256', $record->yaml_content), $record->yaml_hash);
        }
    }
}
