var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * What a list shows for what the person asked: the rows that match a search, a status and a range of dates, and the page of them.
 *
 * The lists are filtered in the page, so nothing here touches the server, the DOM or React.
 *
 * @module     local_servicemanager/lib/listing
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
const parseState = /* @__PURE__ */ __name((search, perpage, options) => {
  const params = new URLSearchParams(search);
  const asked = Number(params.get("perpage"));
  const page = Number(params.get("page"));
  const [from, to] = [params.get("from") ?? "", params.get("to") ?? ""].sort((a, b) => a && b ? a.localeCompare(b) : 0);
  return {
    query: params.get("q") ?? "",
    status: params.get("status") ?? "",
    validation: params.get("validation") ?? "",
    from,
    to,
    perpage: params.has("perpage") && options.includes(asked) ? asked : perpage,
    page: Number.isInteger(page) && page > 0 ? page : 0
  };
}, "parseState");
const stateQuery = /* @__PURE__ */ __name((state, perpage) => {
  const params = new URLSearchParams();
  if (state.query) {
    params.set("q", state.query);
  }
  if (state.status) {
    params.set("status", state.status);
  }
  if (state.validation) {
    params.set("validation", state.validation);
  }
  if (state.from) {
    params.set("from", state.from);
  }
  if (state.to) {
    params.set("to", state.to);
  }
  if (state.perpage !== perpage) {
    params.set("perpage", String(state.perpage));
  }
  if (state.page > 0) {
    params.set("page", String(state.page));
  }
  const text = params.toString();
  return text ? "?" + text : "";
}, "stateQuery");
const boundDay = /* @__PURE__ */ __name((day) => /^\d{4}-\d{2}-\d{2}$/.test(day) && !Number.isNaN(Date.parse(day)) ? day : "", "boundDay");
const matches = /* @__PURE__ */ __name((row, state, dayOf) => {
  if (state.status && !state.status.split(",").includes(row.status ?? "")) {
    return false;
  }
  if (state.validation && !state.validation.split(",").includes(row.validation ?? "")) {
    return false;
  }
  const from = boundDay(state.from);
  const to = boundDay(state.to);
  if (from || to) {
    const day = dayOf(new Date(row.at * 1e3));
    if (from && day < from || to && day > to) {
      return false;
    }
  }
  const words = state.query.toLowerCase().split(/\s+/).filter(Boolean);
  if (words.length === 0) {
    return true;
  }
  const haystack = row.texts.join(" ").toLowerCase();
  return words.every((word) => haystack.includes(word));
}, "matches");
const paginate = /* @__PURE__ */ __name((rows, page, perpage) => {
  const size = perpage > 0 ? perpage : Math.max(1, rows.length);
  const pages = Math.max(1, Math.ceil(rows.length / size));
  const at = Math.min(Math.max(0, page), pages - 1);
  return { rows: rows.slice(at * size, (at + 1) * size), page: at, pages, total: rows.length };
}, "paginate");
const countBy = /* @__PURE__ */ __name((rows) => {
  const counts = {};
  for (const row of rows) {
    const key = row.status ?? "";
    counts[key] = (counts[key] ?? 0) + 1;
  }
  return counts;
}, "countBy");
export {
  countBy,
  matches,
  paginate,
  parseState,
  stateQuery
};
//# sourceMappingURL=listing.dev.js.map
