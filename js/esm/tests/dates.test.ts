/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * Tests of the days that the filters of dates are counted in.
 *
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {datePresets, dayIn, todayIn} from '../src/ds/dates';

/** A moment that is already the 29 December in Perth and still the 28 December in New York. */
const MOMENT = new Date('2026-12-28T18:47:00Z');

describe('dayIn', () => {
    it('writes the day of the moment in the time zone', () => {
        expect(dayIn('Australia/Perth', MOMENT)).toBe('2026-12-29');
        expect(dayIn('America/New_York', MOMENT)).toBe('2026-12-28');
    });

    it('falls back to the zone of the browser for a zone it does not know', () => {
        const browser = Intl.DateTimeFormat().resolvedOptions().timeZone;
        expect(dayIn('Nowhere/Unknown', MOMENT)).toBe(dayIn(browser, MOMENT));
    });
});

describe('todayIn', () => {
    beforeEach(() => {
        jest.useFakeTimers().setSystemTime(MOMENT);
    });

    afterEach(() => {
        jest.useRealTimers();
    });

    it('counts the usual periods from the day in the time zone', () => {
        expect(datePresets(todayIn('Australia/Perth'))[0]).toEqual({key: 'today', from: '2026-12-29', to: '2026-12-29'});
        expect(datePresets(todayIn('America/New_York'))[1]).toEqual({key: 'week', from: '2026-12-22', to: '2026-12-28'});
    });
});
