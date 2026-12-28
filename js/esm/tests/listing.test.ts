/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * Tests of the rows that the dates of a list match.
 *
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {dayFormatter} from '../src/ds/dates';
import {matches, parseState} from '../src/lib/listing';

/** A row made at 00:30 of 29 December in Perth, which is 11:30 of 28 December in New York. */
const row = {texts: ['A service'], at: Date.parse('2026-12-28T16:30:00Z') / 1000};

const asked = (search: string) => parseState(search, 12, [12]);

describe('matches', () => {
    it('compares the day of the row in the time zone with the days asked for', () => {
        const perth = dayFormatter('Australia/Perth');
        const newyork = dayFormatter('America/New_York');
        const state = asked('from=2026-12-29&to=2026-12-29');

        expect(matches(row, state, perth)).toBe(true);
        expect(matches(row, state, newyork)).toBe(false);
        expect(matches(row, asked('to=2026-12-28'), perth)).toBe(false);
        expect(matches(row, asked('to=2026-12-28'), newyork)).toBe(true);
    });

    it('ignores a day that is empty or malformed', () => {
        expect(matches(row, asked('from=soon&to=2026-13-45'), dayFormatter('Australia/Perth'))).toBe(true);
    });
});
