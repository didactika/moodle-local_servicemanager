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

/**
 * The dashboard: searches, filters (status and date) and pages the schemas without asking the server again, keeps the choice of
 * schemas and sends the actions on them; turns the web services and their protocols on or off.
 *
 * What the person asked is kept in the address, so a refresh or a shared link shows the same list.
 *
 * @module     local_servicemanager/dashboard
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Ajax from 'core/ajax';
import Notification from 'core/notification';
import Templates from 'core/templates';
import {add as addToast} from 'core/toast';
import {get_strings as getStrings} from 'core/str';
import {confirm} from 'local_servicemanager/dialogue';
import {init as initMenus, close as closeMenus} from 'local_servicemanager/menu';
import {init as initFilters, orderedDays, presets} from 'local_servicemanager/filters';
import {init as fitTables} from 'local_servicemanager/fit_tables';
import {addressKeeper, dateFilter, drawPager, hasWords, loadPagerStrings, postForm, readState, PAGE_SIZES, pageOf} from
    'local_servicemanager/listing';
import {init as initSearchClear} from 'local_servicemanager/search_clear';

/** The statuses, in the order of the menu. */
const STATUSES = ['healthy', 'warning', 'critical'];

/** What a validation can have found, in the order of the menu. */
const VALIDATIONS = ['errors', 'warnings'];

/**
 * Keeps the columns of a table still: the width the browser gives each column is measured and kept, so a filter never moves them.
 * They are measured again only when the box of the table changes width.
 *
 * @param {HTMLTableElement} table The table.
 */
const keepColumns = (table) => {
    const box = table?.parentElement;
    if (!table || !box) {
        return;
    }
    const freeze = () => {
        const heads = Array.from(table.tHead?.rows[0]?.cells ?? []);
        table.style.tableLayout = '';
        heads.forEach((head) => {
            head.style.width = '';
        });
        const widths = heads.map((head) => head.getBoundingClientRect().width);
        heads.forEach((head, index) => {
            head.style.width = `${widths[index]}px`;
        });
        table.style.tableLayout = 'fixed';
    };
    freeze();
    let width = box.clientWidth;
    new ResizeObserver(() => {
        if (Math.abs(box.clientWidth - width) > 1) {
            width = box.clientWidth;
            freeze();
        }
    }).observe(box);
};

/**
 * Sends a change of the web services, or of one protocol, to the web service that makes it, and draws the strip again with the
 * new state and a message. The page is not reloaded.
 *
 * @param {HTMLElement} region The strip of the state.
 * @param {HTMLFormElement} form The form of the button that was pressed.
 * @returns {Promise<void>}
 */
const sendWebServices = (region, form) => {
    const buttons = region.querySelectorAll('button');
    buttons.forEach((button) => {
        button.disabled = true;
    });
    return Ajax.call([{
        methodname: 'local_servicemanager_set_web_services',
        args: {
            enable: form.elements.enable.value === '1',
            protocol: form.elements.protocol ? form.elements.protocol.value : '',
            returnurl: window.location.pathname + window.location.search,
        },
    }])[0].then((result) => {
        Templates.replaceNode(region, result.html, '');
        return addToast(result.message, {type: 'success'});
    }).catch((error) => {
        buttons.forEach((button) => {
            button.disabled = false;
        });
        Notification.exception(error);
    });
};

/**
 * The buttons of the web services and of the protocols send their change without reloading the page; the one that turns the web
 * services off asks first. The strip is drawn again after each change, so the buttons are found by delegation.
 *
 * @param {HTMLElement} root The dashboard.
 * @param {Object} strings The texts of the confirmation.
 */
const initWebServices = (root, strings) => {
    root.addEventListener('submit', (event) => {
        const form = event.target.closest('[data-region="ws-status"] form');
        if (!form) {
            return;
        }
        event.preventDefault();
        const region = form.closest('[data-region="ws-status"]');
        if (form.querySelector('[data-action="ws-off"]')) {
            confirm(strings.wsOff, strings.wsOffBody, strings.wsOff, () => sendWebServices(region, form)).catch(() => null);
        } else {
            sendWebServices(region, form);
        }
    });
};

/**
 * What the menu of the date says: the period chosen, the two days, or one of them.
 *
 * @param {HTMLElement} menu The menu of the date.
 * @param {Object} state What was asked.
 * @param {Object} strings The texts of a range.
 * @param {string} timezone The time zone of the person.
 * @returns {string} The label.
 */
const dateLabel = (menu, state, strings, timezone) => {
    const found = Object.entries(presets(timezone)).find(([, days]) => days[0] === state.from && days[1] === state.to);
    if (found) {
        return menu.querySelector(`[data-preset="${found[0]}"]`).textContent.trim();
    }
    if (state.from && state.to) {
        return strings.range.replace('{$a->from}', state.from).replace('{$a->to}', state.to);
    }
    if (state.from) {
        return strings.since.replace('{$a}', state.from);
    }
    if (state.to) {
        return strings.until.replace('{$a}', state.to);
    }
    return '';
};

export const init = () => {
    initSearchClear();
    // The box of the table takes the height the window leaves it.
    fitTables();
    const root = document.querySelector('[data-region="servicemanager-dashboard"]');
    if (!root) {
        return;
    }
    initMenus(root);
    const table = root.querySelector('[data-region="schema-table"]');
    if (!table) {
        return;
    }

    const toolbar = root.querySelector('[data-region="filters"]');
    const filters = initFilters(toolbar);
    const rows = [...root.querySelectorAll('[data-region="schema-row"]')];
    const search = root.querySelector('#lsm-search');
    const statusMenu = filters.menu('status');
    const validationMenu = filters.menu('validation');
    const dateMenu = filters.menu('date');
    const from = dateMenu.querySelector('[data-date="from"]');
    const to = dateMenu.querySelector('[data-date="to"]');
    const empty = root.querySelector('[data-region="empty-state"]');
    const pagination = root.querySelector('[data-region="pagination"]');
    const bar = root.querySelector('[data-region="bulk-actions"]');
    const selectAll = root.querySelector('#lsm-select-all');
    const chosen = new Set();
    const state = readState(PAGE_SIZES);
    state.status = (state.status || '').split(',').filter((key) => STATUSES.includes(key)).join(',');
    state.validation = state.validation.split(',').filter((key) => VALIDATIONS.includes(key)).join(',');
    [state.from, state.to] = [state.from, state.to].sort((a, b) => (a && b ? a.localeCompare(b) : 0));
    const keepAddress = addressKeeper(PAGE_SIZES[0]);
    let strings = {range: '', since: '', until: '', selected: '', deleteTitle: '', deleteBody: '', wsOff: '', wsOffBody: ''};
    let pager = {};

    const statuses = () => (state.status ? state.status.split(',') : []);
    const validations = () => (state.validation ? state.validation.split(',') : []);

    const drawSelection = () => {
        if (!bar) {
            return;
        }
        const picked = rows.filter((row) => chosen.has(Number(row.dataset.id)));
        bar.hidden = picked.length === 0;
        bar.querySelector('[data-region="selected-count"]').textContent = strings.selected.replace('{$a}', picked.length);
        bar.querySelector('[data-bulk="enable"]').hidden = !picked.some((row) => row.dataset.enabled === '0');
        bar.querySelector('[data-bulk="disable"]').hidden = !picked.some((row) => row.dataset.enabled === '1');
        root.style.paddingBottom = picked.length ? '5.5rem' : '';
    };

    /**
     * Tick the boxes of a menu of several choices and say what it is narrowed to.
     *
     * @param {String} name The menu.
     * @param {HTMLElement} menu Its element.
     * @param {String[]} picked The values chosen.
     */
    const drawChoices = (name, menu, picked) => {
        menu.querySelectorAll('input[type="checkbox"]').forEach((box) => {
            box.checked = picked.includes(box.value);
        });
        const title = menu.querySelector('[data-region="menu-label"]').dataset.label;
        let label = '';
        if (picked.length === 1) {
            label = menu.querySelector(`input[value="${picked[0]}"]`).dataset.label;
        } else if (picked.length > 1) {
            label = `${title}: ${picked.length}`;
        }
        filters.paint(name, label || title, label !== '');
    };

    const drawFilters = () => {
        const chosenStatuses = statuses();
        const chosenValidations = validations();
        drawChoices('status', statusMenu, chosenStatuses);
        drawChoices('validation', validationMenu, chosenValidations);
        const dates = dateLabel(dateMenu, state, strings, root.dataset.timezone);
        filters.paint('date', dates || dateMenu.querySelector('[data-region="menu-label"]').dataset.label, dates !== '');
        from.value = state.from;
        to.value = state.to;
        from.max = state.to;
        to.min = state.from;
        const applied = (chosenStatuses.length ? 1 : 0) + (chosenValidations.length ? 1 : 0) + (state.from || state.to ? 1 : 0);
        toolbar.dataset.applied = String(applied);
        filters.fit(applied);
        root.querySelector('[data-action="reset-all"]').disabled = applied === 0 && state.query === '';
    };

    const render = () => {
        const counts = {healthy: 0, warning: 0, critical: 0};
        const invalid = {errors: 0, warnings: 0};
        const found = [];
        const chosenStatuses = statuses();
        const chosenValidations = validations();
        const inDates = dateFilter(state, root.dataset.timezone);
        rows.forEach((row) => {
            if (inDates(Number(row.dataset.modified)) && hasWords(row.dataset.text.toLowerCase(), state.query)) {
                const validated = !chosenValidations.length || chosenValidations.includes(row.dataset.validation);
                const inStatus = !chosenStatuses.length || chosenStatuses.includes(row.dataset.status);
                // Each menu counts the rows that the others leave, so each choice says what it would show.
                if (validated) {
                    counts[row.dataset.status] = (counts[row.dataset.status] || 0) + 1;
                }
                if (inStatus && row.dataset.validation) {
                    invalid[row.dataset.validation]++;
                }
                if (validated && inStatus) {
                    found.push(row);
                }
            }
        });

        const range = pageOf(state.page, state.perpage, found.length);
        state.page = range.page;
        const shown = new Set(found.slice(range.from - 1, range.to));
        rows.forEach((row) => {
            row.hidden = !shown.has(row);
        });
        STATUSES.forEach((status) => {
            statusMenu.querySelector(`[data-status-count="${status}"]`).textContent = String(counts[status]);
        });
        VALIDATIONS.forEach((key) => {
            validationMenu.querySelector(`[data-validation-count="${key}"]`).textContent = String(invalid[key]);
        });
        table.hidden = found.length === 0;
        empty.hidden = found.length !== 0;
        drawPager(pagination, state.page, state.perpage, found.length, pager);
        if (selectAll) {
            const visible = rows.filter((row) => !row.hidden);
            selectAll.checked = visible.length > 0 && visible.every((row) => chosen.has(Number(row.dataset.id)));
        }
        rows.forEach((row) => {
            const box = row.querySelector('[data-region="schema-check"]');
            if (box) {
                box.checked = chosen.has(Number(row.dataset.id));
            }
            row.classList.toggle('table-active', chosen.has(Number(row.dataset.id)));
        });
        drawFilters();
        drawSelection();
        keepAddress(state);
    };

    const set = (changes) => {
        Object.assign(state, {page: 0}, changes);
        render();
    };

    const send = (action, ids) => {
        postForm(root.dataset.bulkUrl, {sesskey: root.dataset.sesskey, action, ids});
    };

    search.value = state.query;
    search.addEventListener('input', () => set({query: search.value}));
    search.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && search.value !== '') {
            search.value = '';
            set({query: ''});
        }
    });

    statusMenu.addEventListener('change', () => {
        set({status: [...statusMenu.querySelectorAll('input[type="checkbox"]:checked')].map((box) => box.value).join(',')});
    });
    statusMenu.querySelector('[data-menu-clear]').addEventListener('click', () => set({status: ''}));
    validationMenu.addEventListener('change', () => {
        const boxes = [...validationMenu.querySelectorAll('input[type="checkbox"]:checked')];
        set({validation: boxes.map((box) => box.value).join(',')});
    });
    validationMenu.querySelector('[data-menu-clear]').addEventListener('click', () => set({validation: ''}));
    dateMenu.addEventListener('click', (event) => {
        const preset = event.target.closest('[data-preset]');
        if (preset) {
            const [first, last] = presets(root.dataset.timezone)[preset.dataset.preset];
            filters.open(null, false);
            set({from: first, to: last});
        }
    });
    from.addEventListener('change', () => {
        const [first, last] = orderedDays(from.value, state.to, 'from');
        set({from: first, to: last});
    });
    to.addEventListener('change', () => {
        const [first, last] = orderedDays(state.from, to.value, 'to');
        set({from: first, to: last});
    });
    dateMenu.querySelector('[data-menu-clear]').addEventListener('click', () => set({from: '', to: ''}));

    root.addEventListener('change', (event) => {
        if (event.target.matches('[data-region="perpage"]')) {
            set({perpage: Number(event.target.value)});
        } else if (event.target === selectAll) {
            rows.filter((row) => !row.hidden).forEach((row) => {
                const id = Number(row.dataset.id);
                if (selectAll.checked) {
                    chosen.add(id);
                } else {
                    chosen.delete(id);
                }
            });
            render();
        } else if (event.target.matches('[data-region="schema-check"]')) {
            const id = Number(event.target.value);
            if (event.target.checked) {
                chosen.add(id);
            } else {
                chosen.delete(id);
            }
            render();
        }
    });

    root.addEventListener('click', (event) => {
        const page = event.target.closest('[data-page]');
        const action = event.target.closest('[data-action]');
        const bulk = event.target.closest('[data-bulk]');
        if (page) {
            state.page = Number(page.dataset.page);
            render();
        } else if (action?.dataset.action === 'reset-all') {
            search.value = '';
            set({query: '', status: '', validation: '', from: '', to: ''});
        } else if (action?.dataset.action === 'clear-selection') {
            chosen.clear();
            render();
        } else if (action?.dataset.action === 'toggle-one') {
            const row = action.closest('[data-region="schema-row"]');
            closeMenus(root);
            send(row.dataset.enabled === '1' ? 'disable' : 'enable', [Number(row.dataset.id)]);
        } else if (bulk) {
            const ids = [...chosen];
            if (bulk.dataset.bulk === 'delete') {
                confirm(strings.deleteTitle, strings.deleteBody, strings.deleteTitle, () => send('delete', ids)).catch(() => null);
            } else {
                send(bulk.dataset.bulk, ids);
            }
        }
    });

    const keys = ['filter_date_range', 'filter_date_since', 'filter_date_until', 'selected_count', 'bulk_delete',
        'bulk_delete_confirm', 'ws_disable_services', 'ws_disable_confirm'];
    Promise.all([
        loadPagerStrings(),
        getStrings(keys.map((key) => ({key, component: 'local_servicemanager'}))),
    ]).then(([loadedPager, loaded]) => {
        pager = loadedPager;
        [strings.range, strings.since, strings.until, strings.selected, strings.deleteTitle, strings.deleteBody, strings.wsOff,
            strings.wsOffBody] = loaded;
        initWebServices(root, strings);
        render();
        keepColumns(table);
        return null;
    }).catch(() => {
        render();
        keepColumns(table);
    });
};
