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

namespace local_servicemanager\event;

/**
 * Something that happened to a web service schema or to its token.
 *
 * The other data holds the id the definition gives the schema and its version. It never holds a token nor an address.
 *
 * @package    local_servicemanager
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class schema_event extends \core\event\base {
    /**
     * Log that the current user did this to a schema.
     *
     * @param \stdClass $schema The schema record, with its id, schema_id and version.
     */
    public static function trigger_for(\stdClass $schema): void {
        static::create([
            'context' => \context_system::instance(),
            'objectid' => (int) $schema->id,
            'other' => ['schemaid' => (string) $schema->schema_id, 'version' => (string) $schema->version],
        ])->trigger();
    }

    /**
     * What the person did, as the log describes it.
     *
     * @return string The action, such as "created the web service schema".
     */
    abstract protected function action(): string;

    /**
     * Describe the event.
     *
     * @return string The description.
     */
    public function get_description(): string {
        return "The user with id '{$this->userid}' {$this->action()} '{$this->other['schemaid']}' " .
            "(version {$this->other['version']}).";
    }

    /**
     * The page of the schema.
     *
     * @return \moodle_url The address.
     */
    public function get_url(): \moodle_url {
        return new \moodle_url('/local/servicemanager/pages/view.php', ['id' => $this->objectid]);
    }

    /**
     * The schemas are not part of a course, so no backup restores them.
     *
     * @return array The mapping of the object id.
     */
    public static function get_objectid_mapping(): array {
        return ['db' => 'local_servicemanager_schemas', 'restore' => \core\event\base::NOT_MAPPED];
    }

    /**
     * Nothing in the other data refers to a restored record.
     *
     * @return bool False.
     */
    public static function get_other_mapping(): bool {
        return false;
    }

    /**
     * Set the data every event of a schema shares.
     */
    protected function init(): void {
        $this->data['objecttable'] = 'local_servicemanager_schemas';
        $this->data['edulevel'] = self::LEVEL_OTHER;
    }
}
