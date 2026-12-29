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

use local_servicemanager\schema\additional_users_eraser;

/**
 * Tests for taking addresses out of a definition.
 *
 * @package    local_servicemanager
 * @covers     \local_servicemanager\schema\additional_users_eraser
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class additional_users_eraser_test extends \basic_testcase {
    /** @var string The start of a definition. */
    private const HEAD = "meta:\n  id: \"a.b\"\n  name: \"A\"\ndefinition:\n  functions:\n    - core_webservice_get_site_info\n";

    /**
     * The ways a list is written, and what is left of each.
     *
     * @return array
     */
    public static function definitions(): array {
        return [
            'in the middle of others' => [
                "  additional_users:\n    - a@x.com\n    # Stays.\n    - b@x.com\n  required: []\n",
                "  additional_users:\n    # Stays.\n    - b@x.com\n  required: []\n",
            ],
            'the only one, at the indentation of its key' => [
                "  additional_users: # Who.\n  - 'A@X.com'\nrole:\n  context_levels:\n    - course\n",
                "  # Who.\n  additional_users: []\nrole:\n  context_levels:\n    - course\n",
            ],
            'the last line, with no break' => [
                "  additional_users:\n    - b@x.com\n    - a@x.com",
                "  additional_users:\n    - b@x.com",
            ],
            'lines ending in both characters' => [
                "  additional_users:\r\n    - a@x.com\r\n    - b@x.com\r\n",
                "  additional_users:\r\n    - b@x.com\r\n",
            ],
            'not listed' => [
                "  additional_users:\n    - b@x.com\n",
                "  additional_users:\n    - b@x.com\n",
            ],
            'no list' => ['', ''],
        ];
    }

    /**
     * Only the line of the address goes.
     *
     * @dataProvider definitions
     * @param string $before The end of the definition.
     * @param string $after What it is without a@x.com.
     */
    public function test_an_address_is_taken_out(string $before, string $after): void {
        $eraser = new additional_users_eraser();

        $this->assertSame(self::HEAD . $after, $eraser->erase(self::HEAD . $before, ['a@x.com']));
    }

    /**
     * No address at all takes every entry out.
     */
    public function test_every_address_is_taken_out(): void {
        $yaml = self::HEAD . "  additional_users:\n    - a@x.com\n    - b@x.com\n";

        $this->assertSame(
            self::HEAD . "  additional_users: []\n",
            (new additional_users_eraser())->erase($yaml, null)
        );
    }
}
