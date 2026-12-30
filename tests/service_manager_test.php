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

use local_servicemanager\automation\service_settings;

/**
 * Unit tests for service manager class.
 *
 * @package    local_servicemanager
 * @category   test
 * @author     Eduardo Estrada <me@e2rd0.com>
 * @author     Hector Arrechea
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_servicemanager\automation\service_manager
 */
final class service_manager_test extends \advanced_testcase {
    /**
     * Test creating an external service.
     */
    public function test_create_service(): void {
        global $DB;
        $this->resetAfterTest();

        $manager = new \local_servicemanager\automation\service_manager();
        $serviceid = $manager->create_external_service('test.service', 'Test Service', service_settings::none());

        $this->assertIsInt($serviceid);
        $this->assertGreaterThan(0, $serviceid);

        // Verify service was created.
        $service = $DB->get_record('external_services', ['id' => $serviceid]);
        $this->assertNotFalse($service);
        $this->assertEquals('ws_test_service', $service->shortname);
        $this->assertEquals('Web Service - Test Service', $service->name);
        $this->assertEquals(1, $service->restrictedusers);
        $this->assertEquals(1, $service->enabled);
        $this->assertEquals(0, $service->downloadfiles);
        $this->assertEquals(0, $service->uploadfiles);
        // Sentinel component locks functions from manual editing and survives upgrades.
        $this->assertEquals('local_servicemanager_managed', $service->component);
    }

    /**
     * Test checking whether a service exists.
     */
    public function test_service_exists(): void {
        $this->resetAfterTest();

        $manager = new \local_servicemanager\automation\service_manager();

        // Service doesn't exist yet.
        $this->assertFalse($manager->service_exists(0));

        // Create service.
        $serviceid = $manager->create_external_service('test.service', 'Test Service', service_settings::none());

        // Now it should exist.
        $this->assertTrue($manager->service_exists($serviceid));
    }

    /**
     * Test adding functions to a service.
     */
    public function test_add_functions(): void {
        global $DB;
        $this->resetAfterTest();

        $manager = new \local_servicemanager\automation\service_manager();

        // Create service.
        $serviceid = $manager->create_external_service('test.service', 'Test Service', service_settings::none());

        // Add functions that exist in Moodle core.
        $functions = ['core_webservice_get_site_info'];
        $manager->add_functions_to_service($serviceid, $functions);

        // Verify functions were added.
        $servicefunction = $DB->get_record('external_services_functions', [
            'externalserviceid' => $serviceid,
            'functionname' => 'core_webservice_get_site_info',
        ]);
        $this->assertNotFalse($servicefunction);
        $this->assertEquals(['core_webservice_get_site_info'], $manager->get_service_functions($serviceid));
    }

    /**
     * Test authorizing a user for a service.
     */
    public function test_authorize_user(): void {
        global $DB;
        $this->resetAfterTest();

        // Create a test user.
        $user = $this->getDataGenerator()->create_user();

        $manager = new \local_servicemanager\automation\service_manager();

        // Create service.
        $serviceid = $manager->create_external_service('test.service', 'Test Service', service_settings::none());

        // Authorize user.
        $manager->authorize_user($serviceid, $user->id);

        // Verify authorization.
        $auth = $DB->get_record('external_services_users', [
            'externalserviceid' => $serviceid,
            'userid' => $user->id,
        ]);
        $this->assertNotFalse($auth);
    }

    /**
     * Test service deletion.
     */
    public function test_delete_service(): void {
        $this->resetAfterTest();

        $manager = new \local_servicemanager\automation\service_manager();

        // Create service.
        $serviceid = $manager->create_external_service('test.service', 'Test Service', service_settings::none());
        $this->assertTrue($manager->service_exists($serviceid));

        // Delete service.
        $manager->delete_service($serviceid);

        // Service should no longer exist.
        $this->assertFalse($manager->service_exists($serviceid));
    }

    /**
     * The additional users are found by their address, a deleted account is passed over, and an address nobody has is a
     * warning.
     */
    public function test_additional_users_are_found_by_their_address(): void {
        global $DB;
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $deleted = $generator->create_user(['email' => 'ops@example.com']);
        $DB->set_field('user', 'deleted', 1, ['id' => $deleted->id]);
        $active = $generator->create_user(['email' => 'ops@example.com']);
        $manager = new \local_servicemanager\automation\service_manager();
        $serviceid = $manager->create_external_service('test.service', 'Test Service', service_settings::none());

        $warnings = $manager->authorize_additional_users($serviceid, ['ops@example.com', 'nobody@example.com']);

        $authorised = $DB->get_fieldset_select('external_services_users', 'userid', 'externalserviceid = ?', [$serviceid]);
        $this->assertSame([(int) $active->id], array_map('intval', $authorised));
        $this->assertCount(1, $warnings);
        $this->assertStringContainsString('nobody@example.com', $warnings[0]);
    }

    /**
     * The authorisation is withdrawn from the users of the addresses, except from those who are told to keep it.
     */
    public function test_users_are_deauthorised_by_their_address(): void {
        global $DB;
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $removed = $generator->create_user(['email' => 'removed@example.com']);
        $kept = $generator->create_user(['email' => 'kept@example.com']);
        $manager = new \local_servicemanager\automation\service_manager();
        $serviceid = $manager->create_external_service('test.service', 'Test Service', service_settings::none());
        $manager->authorize_user($serviceid, $removed->id);
        $manager->authorize_user($serviceid, $kept->id);

        $manager->deauthorize_users($serviceid, ['removed@example.com', 'kept@example.com'], [$kept->id]);

        $authorised = $DB->get_fieldset_select('external_services_users', 'userid', 'externalserviceid = ?', [$serviceid]);
        $this->assertSame([(int) $kept->id], array_map('intval', $authorised));
    }

    /**
     * An address written in another case than the account has still names that person, to authorise and to withdraw.
     */
    public function test_additional_users_are_found_whatever_the_case_of_the_address(): void {
        global $DB;
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user(['email' => 'Ops@Example.com']);
        $manager = new \local_servicemanager\automation\service_manager();
        $serviceid = $manager->create_external_service('test.service', 'Test Service', service_settings::none());

        $warnings = $manager->authorize_additional_users($serviceid, ['ops@EXAMPLE.com']);

        $this->assertSame([], $warnings);
        $this->assertSame([(int) $user->id], $manager->get_user_ids(['OPS@example.com']));
        $record = ['externalserviceid' => $serviceid, 'userid' => $user->id];
        $this->assertTrue($DB->record_exists('external_services_users', $record));

        $manager->deauthorize_users($serviceid, ['OPS@EXAMPLE.COM'], []);

        $this->assertFalse($DB->record_exists('external_services_users', $record));
    }
}
