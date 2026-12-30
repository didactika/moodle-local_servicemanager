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
 * Keeps what the last nightly validation found in each schema.
 *
 * @package    local_servicemanager
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class validation_store {
    /** @var string Table of the results. */
    public const TABLE = 'local_servicemanager_results';

    /**
     * Keep the result of validating a schema, in place of the one it had.
     *
     * @param int $schemaid Schema record ID.
     * @param string[] $errors Errors found.
     * @param string[] $warnings Warnings found.
     * @return bool Whether it has errors that the previous result did not say: it fails for the first time, or otherwise.
     */
    public function record(int $schemaid, array $errors, array $warnings): bool {
        global $DB;

        $previous = $this->get($schemaid);
        $record = (object) [
            'schemaid' => $schemaid,
            'errors' => json_encode(array_values($errors)),
            'warnings' => json_encode(array_values($warnings)),
            'timevalidated' => time(),
        ];
        if ($previous) {
            $record->id = $previous->id;
            $DB->update_record(self::TABLE, $record);
        } else {
            $DB->insert_record(self::TABLE, $record);
        }

        $before = $previous ? $previous->errors : [];
        sort($before);
        sort($errors);

        return !empty($errors) && array_values($errors) !== $before;
    }

    /**
     * The result of a schema.
     *
     * @param int $schemaid Schema record ID.
     * @return \stdClass|null The record with errors and warnings as arrays, or null when there is none.
     */
    public function get(int $schemaid): ?\stdClass {
        global $DB;

        $record = $DB->get_record(self::TABLE, ['schemaid' => $schemaid]);

        return $record ? $this->decode($record) : null;
    }

    /**
     * How many errors and warnings the result of each schema has.
     *
     * @return array By schema record ID: ['errors' => int, 'warnings' => int].
     */
    public function counts(): array {
        global $DB;

        $counts = [];
        foreach ($DB->get_records(self::TABLE) as $record) {
            $record = $this->decode($record);
            $counts[(int) $record->schemaid] = [
                'errors' => count($record->errors),
                'warnings' => count($record->warnings),
            ];
        }

        return $counts;
    }

    /**
     * The result of a schema as its page shows it.
     *
     * @param int $schemaid Schema record ID.
     * @return array hasany, and when there is a result: time (when it was validated), passed and groups, one for the errors
     *     and one for the warnings, each with label, tone, icon and findings.
     */
    public function describe(int $schemaid): array {
        $result = $this->get($schemaid);
        if (!$result) {
            return ['hasany' => false];
        }

        $groups = [];
        foreach (['errors' => ['danger', 'circle-xmark'], 'warnings' => ['warning', 'triangle-exclamation']] as $name => $look) {
            if ($result->$name) {
                $groups[] = [
                    'label' => get_string('validation_' . $name, 'local_servicemanager'),
                    'tone' => $look[0],
                    'icon' => $look[1],
                    'findings' => array_map(static fn(string $text): array => ['text' => $text], array_values($result->$name)),
                ];
            }
        }

        return [
            'hasany' => true,
            'time' => get_string('validation_last', 'local_servicemanager', userdate($result->timevalidated)),
            'passed' => empty($groups),
            'groups' => $groups,
        ];
    }

    /**
     * The worst thing the result of each schema found.
     *
     * @return string[] By schema record ID: 'errors' or 'warnings'; a schema with neither is not there.
     */
    public function worst(): array {
        $worst = [];
        foreach ($this->counts() as $schemaid => $count) {
            if ($count['errors'] || $count['warnings']) {
                $worst[$schemaid] = $count['errors'] ? 'errors' : 'warnings';
            }
        }

        return $worst;
    }

    /**
     * Forget the result of a schema, which no longer stands.
     *
     * @param int $schemaid Schema record ID.
     */
    public function clear(int $schemaid): void {
        global $DB;

        $DB->delete_records(self::TABLE, ['schemaid' => $schemaid]);
    }

    /**
     * Take out of every result the messages that name an address.
     *
     * @param string[] $addresses The addresses.
     */
    public function forget_addresses(array $addresses): void {
        global $DB;

        if (!$addresses) {
            return;
        }
        $quoted = implode('|', array_map(static fn(string $address): string => preg_quote($address, '/'), $addresses));
        $pattern = '/(?<![\w.+-])(' . $quoted . ')(?![\w-])/iu';
        $names = static fn(string $message): bool => preg_match($pattern, $message) === 1;

        foreach ($DB->get_records(self::TABLE) as $record) {
            $record = $this->decode($record);
            $errors = array_values(array_filter($record->errors, static fn(string $message): bool => !$names($message)));
            $warnings = array_values(array_filter($record->warnings, static fn(string $message): bool => !$names($message)));
            if (count($errors) === count($record->errors) && count($warnings) === count($record->warnings)) {
                continue;
            }
            $record->errors = json_encode($errors);
            $record->warnings = json_encode($warnings);
            $DB->update_record(self::TABLE, $record);
        }
    }

    /**
     * Turn the stored lists of a result back into arrays.
     *
     * @param \stdClass $record The stored record.
     * @return \stdClass The record.
     */
    private function decode(\stdClass $record): \stdClass {
        $record->errors = (array) json_decode($record->errors, true);
        $record->warnings = (array) json_decode($record->warnings, true);

        return $record;
    }
}
