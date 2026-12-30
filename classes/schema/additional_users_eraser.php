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
 * Takes addresses out of the additional users of a stored definition.
 *
 * Only the lines of the list change, so the comments, the order and the indentation of the definition stay as they are
 * written. What comes out is read again and compared with what went in: when anything but the list would differ, the
 * definition is left alone.
 *
 * @package    local_servicemanager
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class additional_users_eraser {
    /** @var string Matches the break between two lines, so that it can be kept. */
    private const BREAKS = '/(\r\n|\n|\r)/';

    /** @var yaml_parser The reader of the YAML. */
    private $parser;

    /**
     * Create the eraser.
     */
    public function __construct() {
        $this->parser = new yaml_parser();
    }

    /**
     * The definition without some addresses.
     *
     * @param string $yaml Stored definition.
     * @param string[]|null $addresses The addresses to take out, in lower case, or null for all of them.
     * @return string|null The definition, the same one when it lists none of them, or null when it cannot be read or cannot
     *     be rewritten without changing anything else.
     */
    public function erase(string $yaml, ?array $addresses): ?string {
        $data = $this->read($yaml);
        if ($data === null) {
            return null;
        }
        $listed = (array) schema_extractor::additional_users($data);
        $kept = array_values(array_filter($listed, fn($value): bool => !$this->is_one_of($value, $addresses)));
        if (count($kept) === count($listed)) {
            return $yaml;
        }

        $rewritten = $this->rewrite($yaml, $addresses);
        $result = $rewritten === null ? null : $this->read($rewritten);
        if ($result === null || array_values((array) schema_extractor::additional_users($result)) !== $kept) {
            return null;
        }
        unset($data['definition']['additional_users'], $result['definition']['additional_users']);

        return $data == $result ? $rewritten : null;
    }

    /**
     * Read a stored definition.
     *
     * @param string $yaml Stored definition.
     * @return array|null Its data, or null when it cannot be read.
     */
    private function read(string $yaml): ?array {
        try {
            return $this->parser->parse_stored($yaml) ?? [];
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Whether an entry of the list is one of the addresses to take out.
     *
     * @param mixed $value The entry.
     * @param string[]|null $addresses The addresses in lower case, or null for all of them.
     * @return bool
     */
    private function is_one_of($value, ?array $addresses): bool {
        return $addresses === null || (is_string($value) && in_array(\core_text::strtolower($value), $addresses, true));
    }

    /**
     * Take the entries out of the text of the definition.
     *
     * @param string $yaml Stored definition.
     * @param string[]|null $addresses The addresses in lower case, or null for all of them.
     * @return string|null The new text, or null when the list is not found.
     */
    private function rewrite(string $yaml, ?array $addresses): ?string {
        // Lines are at the even positions and the break after each one at the odd ones.
        $parts = preg_split(self::BREAKS, $yaml, -1, PREG_SPLIT_DELIM_CAPTURE);
        $at = $this->find_list($parts);
        if ($at === null) {
            return null;
        }

        preg_match('/^(\s+)additional_users:\s*(.*)$/', $parts[$at], $key);
        [, $indent, $rest] = $key;
        if (strpos($rest, '[') === 0) {
            return $this->rewrite_flow($parts, $at, $indent, $rest, $addresses);
        }

        $entries = 0;
        $removed = [];
        for ($index = $at + 2; $index < count($parts); $index += 2) {
            $line = trim($parts[$index]);
            if ($line === '' || $line[0] === '#') {
                continue;
            }
            if (!preg_match('/^(\s*)-\s+(.*)$/', $parts[$index], $item) || strlen($item[1]) < strlen($indent)) {
                break;
            }
            $entries++;
            if ($this->is_one_of(yaml_scalar::parse($item[2]), $addresses)) {
                $removed[] = $index;
            }
        }

        if (count($removed) === $entries) {
            // A comment on the line of the key goes above it, as the empty list takes its place.
            $comment = $rest === '' ? '' : $indent . $rest . ($parts[$at + 1] ?? "\n");
            $parts[$at] = $comment . $indent . 'additional_users: []';
        }
        foreach ($removed as $index) {
            // The last line has no break after it, so the one before it goes instead.
            $break = isset($parts[$index + 1]) ? $index + 1 : $index - 1;
            unset($parts[$index], $parts[$break]);
        }

        return implode('', $parts);
    }

    /**
     * Take the entries out of a list written in one line between brackets.
     *
     * @param string[] $parts Lines and breaks of the definition.
     * @param int $at Position of the line of the list.
     * @param string $indent Indentation of that line.
     * @param string $rest What follows the key.
     * @param string[]|null $addresses The addresses in lower case, or null for all of them.
     * @return string|null The new text, or null when the list does not end in that line.
     */
    private function rewrite_flow(array $parts, int $at, string $indent, string $rest, ?array $addresses): ?string {
        if (!preg_match('/^\[(.*)\](\s*#.*)?$/', $rest, $list)) {
            return null;
        }
        $kept = array_filter(
            array_map('trim', explode(',', $list[1])),
            fn(string $value): bool => $value !== '' && !$this->is_one_of(yaml_scalar::parse($value), $addresses)
        );
        $parts[$at] = $indent . 'additional_users: [' . implode(', ', $kept) . ']' . ($list[2] ?? '');

        return implode('', $parts);
    }

    /**
     * The line that opens the list of additional users, inside the definition section.
     *
     * @param string[] $parts Lines and breaks of the definition.
     * @return int|null Its position, or null when there is none.
     */
    private function find_list(array $parts): ?int {
        $inside = false;
        $childindent = null;
        for ($index = 0; $index < count($parts); $index += 2) {
            $line = $parts[$index];
            if (trim($line) === '' || preg_match('/^\s*#/', $line)) {
                continue;
            }
            if (!$inside) {
                $inside = preg_match('/^definition:\s*(#.*)?$/', $line) === 1;
                continue;
            }
            if (!preg_match('/^(\s+)\S/', $line, $match)) {
                break;
            }
            $childindent = $childindent ?? $match[1];
            if ($match[1] === $childindent && preg_match('/^\s+additional_users:/', $line)) {
                return $index;
            }
        }

        return null;
    }
}
