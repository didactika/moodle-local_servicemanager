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
use local_servicemanager\health\inspector;
use local_servicemanager\schema\manager;

/**
 * Tests for the optional expiry of the tokens.
 *
 * @package    local_servicemanager
 * @covers     \local_servicemanager\automation\token_manager
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class token_expiry_test extends \advanced_testcase {
    /**
     * A schema with a token.
     *
     * @return \stdClass The schema record.
     */
    private function schema_with_token(): \stdClass {
        $this->setAdminUser();
        $manager = new manager();
        $yaml = "meta:\n  id: \"expiry.test\"\n  name: \"Expiry\"\ndefinition:\n  functions:\n" .
            "    - core_webservice_get_site_info\n";

        return $manager->get_schema($manager->create_schema_with_token($yaml)['id']);
    }

    /**
     * Without a lifetime a token does not expire, and it keeps 32 hexadecimal characters.
     */
    public function test_a_token_does_not_expire_by_default(): void {
        global $DB;
        $this->resetAfterTest();
        $schema = $this->schema_with_token();

        $token = $DB->get_record('external_tokens', ['id' => $schema->tokenid], '*', MUST_EXIST);

        $this->assertEquals(0, $token->validuntil);
        $this->assertMatchesRegularExpression('/^[0-9a-f]{32}$/', $token->token);
        $this->assertSame('', (new token_manager())->describe_expiry((int) $token->id)['text']);
    }

    /**
     * The lifetime applies to tokens made from then on, and replacing one counts it again.
     */
    public function test_the_lifetime_applies_to_new_tokens(): void {
        global $DB;
        $this->resetAfterTest();
        $schema = $this->schema_with_token();
        set_config('token_lifetime', 30, 'local_servicemanager');
        $this->assertEquals(0, $DB->get_field('external_tokens', 'validuntil', ['id' => $schema->tokenid]));

        $result = (new token_manager())->regenerate_token((int) $schema->id);

        $validuntil = (int) $DB->get_field('external_tokens', 'validuntil', ['id' => $result['tokenid']]);
        $this->assertEqualsWithDelta(time() + 30 * DAYSECS, $validuntil, 5);
        $expiry = (new token_manager())->describe_expiry($result['tokenid']);
        $this->assertStringContainsString(userdate($validuntil), $expiry['text']);
    }

    /**
     * What a check says of a token, by how long it has left.
     *
     * @return array
     */
    public static function expiries(): array {
        return [
            'far' => [15 * DAYSECS, 'healthy', 'All checks passed'],
            'within two weeks' => [13 * DAYSECS + HOURSECS, 'warning', 'Token expires in'],
            'past' => [-HOURSECS, 'critical', 'Token expired'],
        ];
    }

    /**
     * The check warns two weeks before and is critical once the token has expired.
     *
     * @dataProvider expiries
     * @param int $left Seconds the token has left.
     * @param string $status The status of the check.
     * @param string $message What it says.
     */
    public function test_the_health_check_follows_the_expiry(int $left, string $status, string $message): void {
        global $DB;
        $this->resetAfterTest();
        $schema = $this->schema_with_token();
        $DB->set_field('external_tokens', 'validuntil', time() + $left, ['id' => $schema->tokenid]);

        $result = (new inspector())->inspect($schema);

        $this->assertSame($status, $result['status']);
        $this->assertStringContainsString($message, $result['message']);
    }
}
