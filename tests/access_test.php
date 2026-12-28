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

use local_servicemanager\external\get_schema;
use local_servicemanager\external\get_schemas;
use local_servicemanager\external\get_version;
use local_servicemanager\local\access;
use local_servicemanager\output\version_rows;
use local_servicemanager\schema\manager;

/**
 * Tests for who can look at what the plugin has.
 *
 * @package    local_servicemanager
 * @covers     \local_servicemanager\local\access
 * @covers     \local_servicemanager\external\get_schema
 * @covers     \local_servicemanager\external\get_schemas
 * @covers     \local_servicemanager\external\get_version
 * @covers     \local_servicemanager\output\version_rows
 * @author     Hector Arrechea
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class access_test extends \advanced_testcase {
    /**
     * Create a schema as the administrator and go on as a person who has one capability, or none.
     *
     * @param string|null $capability The capability, or null for none.
     * @return int Id of the schema.
     */
    private function schema_seen_with(?string $capability): int {
        $this->setAdminUser();
        $yaml = "meta:\n  id: \"access.test\"\n  name: \"Access test\"\n  version: \"1.0.0\"\n" .
            "definition:\n  functions:\n    - core_webservice_get_site_info\n";
        $id = (new manager())->create_schema($yaml)['id'];

        $user = $this->getDataGenerator()->create_user();
        if ($capability !== null) {
            $roleid = $this->getDataGenerator()->create_role();
            assign_capability($capability, CAP_ALLOW, $roleid, \context_system::instance()->id);
            role_assign($roleid, $user->id, \context_system::instance()->id);
        }
        $this->setUser($user);
        return $id;
    }

    /**
     * The capabilities that are enough to look.
     *
     * @return array[] One capability each.
     */
    public static function viewing_capabilities_provider(): array {
        return [
            'view' => ['local/servicemanager:view'],
            'manage' => ['local/servicemanager:manage'],
        ];
    }

    /**
     * Whoever can view or manage reads the schemas and their past versions.
     *
     * @dataProvider viewing_capabilities_provider
     * @param string $capability The only capability of the person.
     */
    public function test_viewing_and_managing_both_allow_looking(string $capability): void {
        global $DB;
        $this->resetAfterTest();
        $id = $this->schema_seen_with($capability);
        $historyid = (int) $DB->get_field('local_servicemanager_history', 'id', ['schemaid' => $id], MUST_EXIST);

        access::require_view(\context_system::instance());

        $this->assertSame('access.test', get_schema::execute($id)['schemaid']);
        $this->assertCount(1, get_schemas::execute());
        $this->assertSame($historyid, get_version::execute($historyid)['id']);
    }

    /**
     * The menu of the administration offers the pages to whoever has their capability, without site configuration.
     *
     * @dataProvider viewing_capabilities_provider
     * @param string $capability The only capability of the person.
     */
    public function test_the_menu_offers_the_pages_without_site_configuration(string $capability): void {
        global $CFG;
        require_once($CFG->libdir . '/adminlib.php');
        $this->resetAfterTest();
        $this->schema_seen_with($capability);

        $root = admin_get_root(true, false);

        $this->assertTrue($root->locate('local_servicemanager_dashboard')->check_access());
        $this->assertSame(
            $capability === 'local/servicemanager:manage',
            $root->locate('local_servicemanager_import')->check_access()
        );
        $this->assertNull($root->locate('local_servicemanager_settings'));
    }

    /**
     * Whoever can view reads the history, and only whoever can manage is offered to roll back.
     *
     * @dataProvider viewing_capabilities_provider
     * @param string $capability The only capability of the person.
     */
    public function test_only_managing_offers_to_roll_back(string $capability): void {
        global $DB, $PAGE;
        $this->resetAfterTest();
        $id = $this->schema_seen_with($capability);
        $DB->set_field('local_servicemanager_schemas', 'version', '2.0.0', ['id' => $id]);
        $PAGE->set_url(new \moodle_url('/local/servicemanager/pages/history.php', ['id' => $id]));

        $rows = version_rows::describe((new manager())->get_schema($id), $PAGE);

        $this->assertSame([$capability === 'local/servicemanager:manage'], array_column($rows, 'canrollback'));
    }

    /**
     * Whoever has neither capability is refused.
     */
    public function test_a_person_without_either_capability_is_refused(): void {
        $this->resetAfterTest();
        $id = $this->schema_seen_with(null);

        $this->expectException(\required_capability_exception::class);
        get_schema::execute($id);
    }
}
