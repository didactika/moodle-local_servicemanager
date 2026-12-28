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

namespace local_servicemanager\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;
use local_servicemanager\local\access;
use local_servicemanager\schema\manager;

// The classes below extend those of core_external, which Moodle 4.0 and 4.1 only have under their old names.
// phpcs:ignore moodle.Files.MoodleInternal.MoodleInternalGlobalState
\local_servicemanager\compat\external_aliases::register();

/**
 * External web service function: get all service schemas.
 *
 * @package    local_servicemanager
 * @author     Eduardo Estrada <me@e2rd0.com>
 * @author     Hector Arrechea
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class get_schemas extends external_api {
    /**
     * Describe the parameters for get_schemas.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([]);
    }

    /**
     * Get all schemas.
     *
     * @return array List of schemas.
     */
    public static function execute(): array {
        global $DB;

        $context = \context_system::instance();
        self::validate_context($context);
        access::require_view($context);

        $schemas = $DB->get_records('local_servicemanager_schemas');
        $states = (new manager())->service_states();
        $result = [];

        foreach ($schemas as $schema) {
            $result[] = [
                'id' => $schema->id,
                'schemaid' => $schema->schema_id,
                'name' => $schema->name,
                'version' => $schema->version,
                'enabled' => $states[$schema->id] ?? (bool) $schema->enabled,
                'timecreated' => $schema->timecreated,
                'timemodified' => $schema->timemodified,
            ];
        }

        return $result;
    }

    /**
     * Describe the return value for get_schemas.
     *
     * @return external_multiple_structure
     */
    public static function execute_returns(): external_multiple_structure {
        return new external_multiple_structure(
            new external_single_structure(
                [
                    'id' => new external_value(PARAM_INT, 'Internal ID of the schema'),
                    'schemaid' => new external_value(PARAM_TEXT, 'Schema unique ID'),
                    'name' => new external_value(PARAM_TEXT, 'Schema name'),
                    'version' => new external_value(PARAM_TEXT, 'Schema version'),
                    'enabled' => new external_value(PARAM_BOOL, 'Whether the schema is enabled'),
                    'timecreated' => new external_value(PARAM_INT, 'Time created'),
                    'timemodified' => new external_value(PARAM_INT, 'Time modified'),
                ]
            )
        );
    }
}
