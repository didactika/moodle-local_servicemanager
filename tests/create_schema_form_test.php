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

use local_servicemanager\form\create_schema_form;

/**
 * Tests for the form where the YAML of a schema is written.
 *
 * @package    local_servicemanager
 * @covers     \local_servicemanager\form\create_schema_form
 * @author     Hector Arrechea
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class create_schema_form_test extends \advanced_testcase {
    /**
     * The errors of a YAML, which repeat what it says, are shown as text.
     */
    public function test_the_validation_errors_are_escaped(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $yaml = "meta:\n  id: \"<img>\"\n  name: \"Written\"\n  version: \"1.0.0\"\n" .
            "definition:\n  functions:\n    - core_webservice_get_site_info\n";

        $errors = (new create_schema_form())->validation(['yamlcontent' => $yaml], []);

        $this->assertStringNotContainsString('<img>', $errors['yamlcontent']);
        $this->assertStringContainsString('&lt;img&gt;', $errors['yamlcontent']);
    }
}
