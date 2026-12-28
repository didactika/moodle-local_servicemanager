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

/**
 * History manager for schema versioning and rollback.
 *
 * @package    local_servicemanager
 * @author     Eduardo Estrada <me@e2rd0.com>
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class history_manager {
    /** @var string Table name for history */
    const TABLE = 'local_servicemanager_history';

    /**
     * Save a version snapshot of the schema.
     *
     * @param int $schemaid Schema ID.
     * @param string $version Version string.
     * @param string $yamlcontent YAML content.
     * @param string|null $reason Change reason.
     * @return int The history record ID.
     */
    public function save_version(int $schemaid, string $version, string $yamlcontent, ?string $reason = null): int {
        global $DB, $USER;

        $record = new \stdClass();
        $record->schemaid = $schemaid;
        $record->version = $version;
        $record->yaml_content = $yamlcontent;
        $record->yaml_hash = hash('sha256', $yamlcontent);
        $record->change_reason = $reason;
        $record->changedby = $USER->id;
        $record->timecreated = time();

        return $DB->insert_record(self::TABLE, $record);
    }

    /**
     * Check if a version already exists for this schema.
     *
     * @param int $schemaid Schema ID.
     * @param string $version Version string.
     * @return bool True if exists.
     */
    public function version_exists(int $schemaid, string $version): bool {
        global $DB;
        return $DB->record_exists(self::TABLE, ['schemaid' => $schemaid, 'version' => $version]);
    }

    /**
     * Get version history for a schema.
     *
     * @param int $schemaid Schema ID.
     * @param int $limit Maximum number of records.
     * @return array Array of history records; the fields of the person are null when there is no such user.
     */
    public function get_history(int $schemaid, int $limit = 50): array {
        global $DB;

        $sql = "SELECT h.*, u.firstname, u.lastname, u.middlename, u.alternatename,
                       u.firstnamephonetic, u.lastnamephonetic, u.picture, u.email, u.imagealt
                FROM {" . self::TABLE . "} h
                LEFT JOIN {user} u ON u.id = h.changedby
                WHERE h.schemaid = :schemaid
                ORDER BY h.timecreated DESC";

        return $DB->get_records_sql($sql, ['schemaid' => $schemaid], 0, $limit);
    }

    /**
     * The versions of a schema as a list, without their YAML, which is the heavy part of each record and is asked for when one is
     * opened.
     *
     * @param int $schemaid Schema ID.
     * @param int $limit Maximum number of records.
     * @return array The versions, newest first, with the fields of the person who made each, null when there is no such user.
     */
    public function list_versions(int $schemaid, int $limit = 500): array {
        global $DB;

        $sql = "SELECT h.id, h.schemaid, h.version, h.change_reason, h.changedby, h.timecreated,
                       u.firstname, u.lastname, u.middlename, u.alternatename,
                       u.firstnamephonetic, u.lastnamephonetic, u.picture, u.email, u.imagealt
                FROM {" . self::TABLE . "} h
                LEFT JOIN {user} u ON u.id = h.changedby
                WHERE h.schemaid = :schemaid
                ORDER BY h.timecreated DESC, h.id DESC";

        return $DB->get_records_sql($sql, ['schemaid' => $schemaid], 0, $limit);
    }

    /**
     * Get a specific version record.
     *
     * @param int $historyid History record ID.
     * @return \stdClass|false The history record or false.
     */
    public function get_version(int $historyid) {
        global $DB;

        return $DB->get_record(self::TABLE, ['id' => $historyid]);
    }

    /**
     * Get a version record that must belong to a schema.
     *
     * @param int $schemaid Schema ID.
     * @param int $historyid History record ID.
     * @return \stdClass The history record.
     * @throws \moodle_exception If there is no such record or it is of another schema.
     */
    public function require_version(int $schemaid, int $historyid): \stdClass {
        $version = $this->get_version($historyid);
        if (!$version || (int) $version->schemaid !== $schemaid) {
            throw new \moodle_exception('historynotfound', 'local_servicemanager');
        }

        return $version;
    }

    /**
     * Rollback schema to a previous version.
     *
     * The state being left is kept as a version when the history does not end in it, and only once the rollback succeeded.
     *
     * @param int $schemaid Schema ID.
     * @param int $historyid History record ID to rollback to.
     * @return bool Success.
     * @throws \moodle_exception If history record not found.
     */
    public function rollback(int $schemaid, int $historyid): bool {
        global $DB;

        $history = $this->require_version($schemaid, $historyid);
        $manager = new manager();

        $current = $DB->get_record('local_servicemanager_schemas', ['id' => $schemaid]);
        $needsbackup = false;
        if ($current) {
            $latest = $this->get_history($schemaid, 1);
            $latesthash = $latest ? reset($latest)->yaml_hash : '';
            $needsbackup = (new yaml_parser())->get_hash($current->yaml_content) !== $latesthash;
        }

        $manager->restore_schema($schemaid, $history->yaml_content);

        if ($needsbackup) {
            $this->save_version(
                $schemaid,
                $current->version,
                $current->yaml_content,
                get_string('rollback_backup', 'local_servicemanager')
            );
        }

        // DO NOT log a new history entry for the rollback result itself.
        // Ideally, we just moved the state to a previous point.
        // The "Backup" preserves the state we left.
        // The old history entry still exists.
        // Users prefer not to see "Restored to X" as a new top entry if X is already in history.
        // However, if we don't log it, the "Current" state on dashboard matches the OLD history entry, but
        // there is no record of "Action: Rollback performed at [time]".
        // But user requested "si restauro no se creen copias de una version".
        // Use a lightweight record? No, let's skip the new entry as per request.

        return true;
    }

    /**
     * Compare two versions and return diff.
     *
     * @param int $historyid1 First history ID.
     * @param int $historyid2 Second history ID.
     * @return array Array with 'lines1', 'lines2', and 'diff'.
     */
    public function compare_versions(int $historyid1, int $historyid2): array {
        $v1 = $this->get_version($historyid1);
        $v2 = $this->get_version($historyid2);

        if (!$v1 || !$v2) {
            return ['lines1' => [], 'lines2' => [], 'diff' => []];
        }

        $lines1 = explode("\n", $v1->yaml_content);
        $lines2 = explode("\n", $v2->yaml_content);

        // Simple line-by-line diff.
        $max = max(count($lines1), count($lines2));
        $diff = [];

        for ($i = 0; $i < $max; $i++) {
            $l1 = $lines1[$i] ?? null;
            $l2 = $lines2[$i] ?? null;

            if ($l1 === $l2) {
                // Unchanged.
                $diff[] = ['type' => 'unchanged', 'content' => $l1];
            } else if ($l1 !== null && $l2 === null) {
                // Deleted.
                $diff[] = ['type' => 'deleted', 'content' => $l1];
            } else if ($l1 === null && $l2 !== null) {
                // Added.
                $diff[] = ['type' => 'added', 'content' => $l2];
            } else {
                // Modified (show as deleted then added for simplicity in side-by-side).
                $diff[] = ['type' => 'modified_deleted', 'content' => $l1];
                $diff[] = ['type' => 'modified_added', 'content' => $l2];
            }
        }

        return ['lines1' => $lines1, 'lines2' => $lines2, 'diff' => $diff];
    }


    /**
     * Delete history for a schema.
     *
     * @param int $schemaid Schema ID.
     * @return bool Success.
     */
    public function delete_schema_history(int $schemaid): bool {
        global $DB;

        return $DB->delete_records(self::TABLE, ['schemaid' => $schemaid]);
    }

    /**
     * Get the count of versions for a schema.
     *
     * @param int $schemaid Schema ID.
     * @return int Count of versions.
     */
    public function get_version_count(int $schemaid): int {
        global $DB;

        return $DB->count_records(self::TABLE, ['schemaid' => $schemaid]);
    }
}
