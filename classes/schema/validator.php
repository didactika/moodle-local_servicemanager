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

namespace local_servicemanager\schema;

use local_servicemanager\automation\capability_calculator;
use local_servicemanager\automation\role_settings;

/**
 * Validator for service schema definitions
 *
 * @package    local_servicemanager
 * @author     Eduardo Estrada <me@e2rd0.com>
 * @author     Hector Arrechea
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class validator {
    /** @var yaml_parser */
    protected $parser;

    /** @var capability_calculator */
    protected $capcalc;

    /**
     * Constructor
     */
    public function __construct() {
        $this->parser = new yaml_parser();
        $this->capcalc = new capability_calculator();
    }

    /**
     * Validate a schema against current Moodle state
     *
     * @param array $data Parsed YAML data
     * @param int|null $excludeschemaid Schema ID to exclude from uniqueness check (for updates)
     * @return array ['errors' => [], 'warnings' => []]
     */
    public function validate(array $data, ?int $excludeschemaid = null): array {
        // Validate structure first: nothing below can be trusted without it.
        $structureerrors = $this->parser->validate_structure($data);
        if (!empty($structureerrors)) {
            return ['errors' => $structureerrors, 'warnings' => []];
        }

        $functions = $this->check_functions(schema_extractor::functions($data));
        $role = $this->check_role_settings(schema_extractor::role_settings($data));

        return [
            'errors' => array_merge(
                $this->check_uniqueness(schema_extractor::meta($data), $excludeschemaid),
                $functions['errors'],
                $role['errors']
            ),
            'warnings' => array_merge(
                $this->check_required_plugins(schema_extractor::required_plugins($data)),
                $functions['warnings'],
                $role['warnings'],
                $this->check_additional_users(schema_extractor::additional_users($data))
            ),
        ];
    }

    /**
     * Check that the schema's ID and name are not already taken.
     *
     * Role and service names are derived from meta.name, so a duplicate name
     * would collide in Moodle even though only the ID is the key here.
     *
     * @param array $meta Meta section
     * @param int|null $excludeschemaid Schema ID to exclude (for updates)
     * @return array Error strings
     */
    protected function check_uniqueness(array $meta, ?int $excludeschemaid): array {
        global $DB;

        $errors = [];

        $existing = $DB->get_record('local_servicemanager_schemas', ['schema_id' => $meta['id']]);
        if ($existing && ($excludeschemaid === null || $existing->id != $excludeschemaid)) {
            $errors[] = get_string('error_schema_id_exists', 'local_servicemanager', $meta['id']);
        }

        $existingbyname = $DB->get_record('local_servicemanager_schemas', ['name' => $meta['name']]);
        if ($existingbyname && ($excludeschemaid === null || $existingbyname->id != $excludeschemaid)) {
            $errors[] = get_string('error_schema_name_exists', 'local_servicemanager', $meta['name']);
        }

        return $errors;
    }

    /**
     * Check the plugins the schema says it needs.
     *
     * A missing plugin is only a warning: the service can be provisioned and
     * will start working once the plugin is installed.
     *
     * @param array $plugins Plugin names
     * @return array Warning strings
     */
    protected function check_required_plugins(array $plugins): array {
        $warnings = [];

        foreach ($plugins as $plugin) {
            if (!$this->plugin_exists($plugin)) {
                $warnings[] = get_string('warning_plugin_not_installed', 'local_servicemanager', $plugin);
            }
        }

        return $warnings;
    }

    /**
     * Check the declared functions for duplicates and for existence.
     *
     * A missing function the schema marks critical is an error; any other
     * missing function is a warning.
     *
     * @param array $functions Functions with 'name' and 'critical' keys
     * @return array ['errors' => [], 'warnings' => []]
     */
    protected function check_functions(array $functions): array {
        $errors = [];
        $warnings = [];
        $seen = [];

        foreach ($functions as $func) {
            $funcname = $func['name'];

            if (isset($seen[$funcname])) {
                $errors[] = get_string('error_duplicate_function', 'local_servicemanager', $funcname);
                continue;
            }
            $seen[$funcname] = true;

            if ($this->capcalc->function_exists($funcname)) {
                continue;
            }

            if ($func['critical']) {
                $errors[] = get_string('error_critical_function_missing', 'local_servicemanager', $funcname);
            } else {
                $warnings[] = get_string('warning_function_missing', 'local_servicemanager', $funcname);
            }
        }

        return ['errors' => $errors, 'warnings' => $warnings];
    }

    /**
     * Check what the schema says about its role.
     *
     * A role that does not exist is an error, because the relation cannot be made. A capability that does not exist is a warning,
     * since it may belong to a plugin that is not installed yet.
     *
     * @param role_settings $settings What the schema says about its role
     * @return array ['errors' => [], 'warnings' => []]
     */
    protected function check_role_settings(role_settings $settings): array {
        global $DB;

        $errors = [];
        $warnings = [];
        foreach ($settings->all_roles() as $shortname) {
            if (!$DB->record_exists('role', ['shortname' => $shortname])) {
                $errors[] = get_string('error_role_not_found', 'local_servicemanager', $shortname);
            }
        }
        foreach ($settings->all_capabilities() as $capability) {
            if (!$this->capcalc->capability_exists($capability)) {
                $warnings[] = get_string('warning_capability_not_found', 'local_servicemanager', $capability);
            }
        }
        return ['errors' => $errors, 'warnings' => $warnings];
    }

    /**
     * Check the extra accounts the schema wants authorized.
     *
     * @param array $emails Email addresses
     * @return array Warning strings
     */
    protected function check_additional_users(array $emails): array {
        $warnings = [];

        foreach ($emails as $email) {
            if (!$this->user_exists_by_email($email)) {
                $warnings[] = get_string('warning_user_email_not_found', 'local_servicemanager', $email);
            }
        }

        return $warnings;
    }

    /**
     * Check if a plugin exists
     *
     * @param string $pluginname Plugin name (e.g., 'local_mytools')
     * @return bool
     */
    protected function plugin_exists(string $pluginname): bool {
        $pluginman = \core_plugin_manager::instance();
        $parts = explode('_', $pluginname, 2);

        if (count($parts) < 2) {
            return false;
        }

        $type = $parts[0];
        $name = $parts[1];

        $plugins = $pluginman->get_plugins_of_type($type);
        return isset($plugins[$name]);
    }

    /**
     * Check if a user exists by email
     *
     * @param string $email Email address
     * @return bool
     */
    protected function user_exists_by_email(string $email): bool {
        global $DB;
        return $DB->record_exists_select(
            'user',
            'LOWER(email) = :email AND deleted = 0',
            ['email' => \core_text::strtolower($email)]
        );
    }

    /**
     * Validate YAML content string
     *
     * @param string $content YAML content
     * @param int|null $excludeschemaid Schema ID to exclude
     * @return array ['errors' => [], 'warnings' => [], 'data' => array|null]
     */
    public function validate_content(string $content, ?int $excludeschemaid = null): array {
        try {
            $data = $this->parser->parse($content);
            if ($data === null) {
                return [
                    'errors' => [get_string('error_invalid_yaml', 'local_servicemanager', 'Empty or invalid content')],
                    'warnings' => [],
                    'data' => null,
                ];
            }

            $result = $this->validate($data, $excludeschemaid);
            $result['data'] = $data;
            return $result;
        } catch (\moodle_exception $e) {
            return [
                'errors' => [$e->getMessage()],
                'warnings' => [],
                'data' => null,
            ];
        }
    }
}
