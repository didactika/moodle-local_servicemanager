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
 * Unit tests for updating a schema: the version rules, and repairing Moodle
 * objects that were deleted behind the plugin's back.
 *
 * @package    local_servicemanager
 * @category   test
 * @author     Eduardo Estrada <me@e2rd0.com>
 * @author     Hector Arrechea
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_servicemanager\schema\manager
 * @covers     \local_servicemanager\schema\provisioner
 * @covers     \local_servicemanager\schema\version_policy
 */
final class manager_update_test extends \advanced_testcase {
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
     * Test updating a schema with content change (Valid).
     * Content changes -> Version MUST increment.
     */
    public function test_update_schema_valid_content_change(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $manager = new \local_servicemanager\schema\manager();
        $result = $manager->create_schema($this->get_valid_yaml());

        // Add a function (content change) AND increment version.
        $updateyaml = <<<YAML
meta:
  id: "test.service"
  name: "Updated Test Service"
  version: "1.1.0"
definition:
  functions:
    - core_webservice_get_site_info
    - core_user_get_users
YAML;

        $manager->update_schema($result['id'], $updateyaml);

        $schema = $DB->get_record('local_servicemanager_schemas', ['id' => $result['id']]);
        $this->assertEquals('Updated Test Service', $schema->name);
        $this->assertEquals('1.1.0', $schema->version);
    }

    /**
     * Test updating a schema with only metadata change (Valid).
     * Content same -> Version MUST stay same.
     */
    public function test_update_schema_valid_metadata_only(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $manager = new \local_servicemanager\schema\manager();
        $result = $manager->create_schema($this->get_valid_yaml());

        // Change name only, keep version 1.0.0.
        $updateyaml = <<<YAML
meta:
  id: "test.service"
  name: "Renamed Service"
  version: "1.0.0"
definition:
  functions:
    - core_webservice_get_site_info
YAML;

        $manager->update_schema($result['id'], $updateyaml);

        $schema = $DB->get_record('local_servicemanager_schemas', ['id' => $result['id']]);
        $this->assertEquals('Renamed Service', $schema->name);
        $this->assertEquals('1.0.0', $schema->version);
    }

    /**
     * Test updating schema: Content changed but Version NOT incremented, so the plugin increments it.
     */
    public function test_update_schema_content_change_with_same_version_is_bumped(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $manager = new \local_servicemanager\schema\manager();
        $result = $manager->create_schema($this->get_valid_yaml());

        // Add function, keep 1.0.0.
        $updateyaml = <<<YAML
meta:
  id: "test.service"
  name: "Test Service"
  version: "1.0.0"
definition:
  functions:
    - core_webservice_get_site_info
    - core_user_get_users
YAML;

        $outcome = $manager->update_schema($result['id'], $updateyaml);

        $this->assertEquals('1.0.1', $outcome['version']);
        $this->assertTrue($outcome['adjusted']);
        $this->assertEquals('1.0.1', $DB->get_field('local_servicemanager_schemas', 'version', ['id' => $result['id']]));
    }

    /**
     * Test updating schema: Content same but another Version, so the version is kept.
     */
    public function test_update_schema_metadata_only_keeps_the_version(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $manager = new \local_servicemanager\schema\manager();
        $result = $manager->create_schema($this->get_valid_yaml());

        // Same content, but increment to 1.1.0.
        $updateyaml = <<<YAML
meta:
  id: "test.service"
  name: "Test Service"
  version: "1.1.0"
definition:
  functions:
    - core_webservice_get_site_info
YAML;

        $manager->update_schema($result['id'], $updateyaml);

        $this->assertEquals('1.0.0', $DB->get_field('local_servicemanager_schemas', 'version', ['id' => $result['id']]));
    }

    /**
     * Test that restore_schema accepts a version an ordinary update would reject.
     */
    public function test_restore_schema_allows_going_backwards(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $manager = new \local_servicemanager\schema\manager();
        $result = $manager->create_schema($this->get_valid_yaml());
        $id = $result['id'];

        // Move forward first.
        $updateyaml = <<<YAML
meta:
  id: "test.service"
  name: "Test Service"
  version: "1.1.0"
definition:
  functions:
    - core_webservice_get_site_info
    - core_user_get_users
YAML;
        $manager->update_schema($id, $updateyaml);

        // Restoring the original content moves the version back down.
        $manager->restore_schema($id, $this->get_valid_yaml());

        $schema = $DB->get_record('local_servicemanager_schemas', ['id' => $id]);
        $this->assertEquals('1.0.0', $schema->version);
    }

    /**
     * Test that update_schema self-heals a deleted role and service, and reattaches
     * the surviving token to the newly created service. The user is left intact here
     * so the token survives (core delete_user() would also remove the user's tokens).
     */
    public function test_update_schema_self_heals_role_service_and_reattaches_token(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $manager = new \local_servicemanager\schema\manager();
        $result = $manager->create_schema_with_token($this->get_valid_yaml());
        $id = $result['id'];

        $before = $DB->get_record('local_servicemanager_schemas', ['id' => $id]);
        $this->assertNotEmpty($before->userid);
        $this->assertNotEmpty($before->roleid);
        $this->assertNotEmpty($before->serviceid);
        $this->assertNotEmpty($before->tokenid);
        $oldtokenid = $before->tokenid;

        // Delete the role and service out-of-band, but keep the user and the token.
        $DB->delete_records('role', ['id' => $before->roleid]);
        $DB->delete_records('external_services', ['id' => $before->serviceid]);

        // Update with a content change (new function) + version bump so it validates.
        $updateyaml = <<<YAML
meta:
  id: "test.service"
  name: "Test Service"
  version: "1.1.0"
definition:
  functions:
    - core_webservice_get_site_info
    - core_user_get_users
YAML;
        $manager->update_schema($id, $updateyaml);

        $after = $DB->get_record('local_servicemanager_schemas', ['id' => $id]);

        // Role and service were recreated and written back; the user is unchanged.
        $this->assertEquals($before->userid, $after->userid);
        $this->assertNotEquals($before->roleid, $after->roleid);
        $this->assertNotEquals($before->serviceid, $after->serviceid);
        $this->assertTrue($DB->record_exists('role', ['id' => $after->roleid]));
        $this->assertTrue($DB->record_exists('external_services', ['id' => $after->serviceid]));

        // The surviving token was reattached to the newly created service.
        $this->assertEquals($oldtokenid, $after->tokenid);
        $token = $DB->get_record('external_tokens', ['id' => $oldtokenid]);
        $this->assertNotFalse($token);
        $this->assertEquals($after->serviceid, $token->externalserviceid);
    }

    /**
     * Test that update_schema recreates the service user when it was deleted out-of-band
     * and reassigns it, writing the new user id back to the schema row.
     */
    public function test_update_schema_recreates_deleted_user(): void {
        global $DB, $CFG;
        require_once($CFG->dirroot . '/user/lib.php');
        $this->resetAfterTest();
        $this->setAdminUser();

        $manager = new \local_servicemanager\schema\manager();
        $result = $manager->create_schema($this->get_valid_yaml());
        $id = $result['id'];

        $before = $DB->get_record('local_servicemanager_schemas', ['id' => $id]);

        // Delete the user the production way (munges the username so it can be reused).
        delete_user($DB->get_record('user', ['id' => $before->userid]));
        $this->assertFalse($DB->record_exists('user', ['id' => $before->userid, 'deleted' => 0]));

        $updateyaml = <<<YAML
meta:
  id: "test.service"
  name: "Test Service"
  version: "1.1.0"
definition:
  functions:
    - core_webservice_get_site_info
    - core_user_get_users
YAML;
        $manager->update_schema($id, $updateyaml);

        $after = $DB->get_record('local_servicemanager_schemas', ['id' => $id]);

        // A fresh, active user was provisioned and written back to the schema row.
        $this->assertNotEquals($before->userid, $after->userid);
        $this->assertTrue($DB->record_exists('user', ['id' => $after->userid, 'deleted' => 0]));
        $newuser = $DB->get_record('user', ['id' => $after->userid]);
        $this->assertEquals('ws.test.service', $newuser->username);
    }

    /**
     * Test that update_schema clears the token reference when both the service
     * and its token were deleted out-of-band.
     */
    public function test_update_schema_clears_stale_token_when_token_gone(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $manager = new \local_servicemanager\schema\manager();
        $result = $manager->create_schema_with_token($this->get_valid_yaml());
        $id = $result['id'];

        $before = $DB->get_record('local_servicemanager_schemas', ['id' => $id]);

        // Delete the service AND its token.
        $DB->delete_records('external_services', ['id' => $before->serviceid]);
        $DB->delete_records('external_tokens', ['id' => $before->tokenid]);

        $updateyaml = <<<YAML
meta:
  id: "test.service"
  name: "Test Service"
  version: "1.1.0"
definition:
  functions:
    - core_webservice_get_site_info
    - core_user_get_users
YAML;
        $manager->update_schema($id, $updateyaml);

        $after = $DB->get_record('local_servicemanager_schemas', ['id' => $id]);

        // A new service was created and the stale token reference was cleared.
        $this->assertNotEmpty($after->serviceid);
        $this->assertNotEquals($before->serviceid, $after->serviceid);
        $this->assertEquals(0, $after->tokenid);
    }

    /**
     * Test a schema stored with indentation the strict reader rejects can still be replaced.
     *
     * Releases before 1.0.3 saved such YAML when the yaml extension was missing.
     */
    public function test_update_schema_replaces_legacy_mis_indented_yaml(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        if (function_exists('yaml_parse')) {
            $this->markTestSkipped('Only the fallback parser ever stored mis-indented YAML.');
        }

        $manager = new \local_servicemanager\schema\manager();
        $result = $manager->create_schema($this->get_valid_yaml());
        $id = $result['id'];

        $legacyyaml = "meta:\n  id: \"test.service\"\n  name: \"Test Service\"\n  version: \"1.0.0\"\n"
            . "definition:\n  functions:\n    - core_webservice_get_site_info\n  extra_capabilities:\n- \"aaaa\"\n";
        $DB->set_field('local_servicemanager_schemas', 'yaml_content', $legacyyaml, ['id' => $id]);

        // The stray item of the legacy YAML gave the role nothing, so the update changes the functions to be a change.
        $updateyaml = <<<YAML
meta:
  id: "test.service"
  name: "Test Service"
  version: "1.1.0"
definition:
  functions:
    - core_webservice_get_site_info
    - core_user_get_users
  extra_capabilities:
YAML;
        $manager->update_schema($id, $updateyaml);

        $after = $DB->get_record('local_servicemanager_schemas', ['id' => $id]);
        $this->assertEquals('1.1.0', $after->version);
        $this->assertEquals($updateyaml, $after->yaml_content);
    }

    /**
     * The YAML of the test schema with a list of additional users.
     *
     * @param string[] $emails Their addresses.
     * @return string
     */
    private function yaml_with_users(array $emails): string {
        $yaml = $this->get_valid_yaml() . "\n";
        if ($emails) {
            $yaml .= "  additional_users:\n    - " . implode("\n    - ", $emails) . "\n";
        }
        return $yaml;
    }

    /**
     * Whether a user is authorised on the service of a schema.
     *
     * @param int $id Schema record ID.
     * @param int $userid User ID.
     * @return bool
     */
    private function is_authorised(int $id, int $userid): bool {
        global $DB;
        $serviceid = $DB->get_field('local_servicemanager_schemas', 'serviceid', ['id' => $id]);
        return $DB->record_exists('external_services_users', ['externalserviceid' => $serviceid, 'userid' => $userid]);
    }

    /**
     * A user whose address is removed loses the authorisation, and a user authorised by hand keeps it.
     */
    public function test_a_removed_additional_user_loses_the_authorisation(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $removed = $generator->create_user(['email' => 'removed@example.com']);
        $listed = $generator->create_user(['email' => 'listed@example.com']);
        $byhand = $generator->create_user(['email' => 'byhand@example.com']);
        $manager = new \local_servicemanager\schema\manager();
        $id = $manager->create_schema($this->yaml_with_users(['removed@example.com', 'listed@example.com']))['id'];
        $serviceid = (int) $DB->get_field('local_servicemanager_schemas', 'serviceid', ['id' => $id]);
        (new \local_servicemanager\automation\service_manager())->authorize_user($serviceid, $byhand->id);

        $manager->update_schema($id, $this->yaml_with_users(['listed@example.com']));

        $this->assertFalse($this->is_authorised($id, $removed->id));
        $this->assertTrue($this->is_authorised($id, $listed->id));
        $this->assertTrue($this->is_authorised($id, $byhand->id));
    }

    /**
     * The service user stays authorised when its address is removed from the list.
     */
    public function test_the_service_user_stays_authorised_when_its_address_is_removed(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $manager = new \local_servicemanager\schema\manager();
        $id = $manager->create_schema($this->get_valid_yaml())['id'];
        $userid = (int) $DB->get_field('local_servicemanager_schemas', 'userid', ['id' => $id]);
        $email = $DB->get_field('user', 'email', ['id' => $userid]);
        $manager->update_schema($id, $this->yaml_with_users([$email]));

        $manager->update_schema($id, $this->yaml_with_users([]));

        $this->assertTrue($this->is_authorised($id, $userid));
    }

    /**
     * Rolling back restores the authorisations of the version: the users it did not list lose theirs.
     */
    public function test_a_rollback_restores_the_additional_users(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $first = $generator->create_user(['email' => 'first@example.com']);
        $second = $generator->create_user(['email' => 'second@example.com']);
        $manager = new \local_servicemanager\schema\manager();
        $id = $manager->create_schema($this->yaml_with_users(['first@example.com']))['id'];
        $manager->update_schema($id, $this->yaml_with_users(['second@example.com']));
        $this->assertFalse($this->is_authorised($id, $first->id));
        $version = $DB->get_record('local_servicemanager_history', ['schemaid' => $id, 'version' => '1.0.0'], '*', MUST_EXIST);

        (new \local_servicemanager\schema\history_manager())->rollback($id, (int) $version->id);

        $this->assertTrue($this->is_authorised($id, $first->id));
        $this->assertFalse($this->is_authorised($id, $second->id));
    }

    /**
     * The reason of a version names the schema, on creation and on update.
     */
    public function test_the_reason_of_a_version_names_the_schema(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $manager = new \local_servicemanager\schema\manager();
        $id = $manager->create_schema($this->get_valid_yaml())['id'];
        $manager->update_schema($id, $this->get_valid_yaml() . "\n    - core_user_get_users\n");

        $reasons = $DB->get_records_menu('local_servicemanager_history', ['schemaid' => $id], 'id', 'version, change_reason');

        $this->assertSame([
            '1.0.0' => get_string('schema_created_success', 'local_servicemanager', 'Test Service'),
            '1.0.1' => get_string('schema_updated_success', 'local_servicemanager', 'Test Service'),
        ], $reasons);
    }
}
