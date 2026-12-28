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

        $this->assertCount(2, $items);
        foreach ($items as $item) {
            $this->assertArrayHasKey('yaml_content', $item->get_privacy_fields());
        }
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
     * The export names the schema and its versions, and deleting leaves the definition as it was.
     */
    public function test_the_listing_is_exported_and_not_deleted(): void {
        global $DB;
        $this->resetAfterTest();
        [$user, $id] = $this->listed_user();
        $context = \context_system::instance();
        $approved = new approved_contextlist($user, 'local_servicemanager', [$context->id]);
        $before = $DB->get_field('local_servicemanager_schemas', 'yaml_content', ['id' => $id]);

        provider::export_user_data($approved);
        $data = writer::with_context($context)->get_data(
            [get_string('privacy:additionalusers', 'local_servicemanager')]
        );
        provider::delete_data_for_user($approved);

        $this->assertSame('privacy.test', $data->schemas[0]->schema_id);
        $this->assertSame(['1.0.0'], $data->schemas[0]->versions);
        $this->assertSame($before, $DB->get_field('local_servicemanager_schemas', 'yaml_content', ['id' => $id]));
    }
}
