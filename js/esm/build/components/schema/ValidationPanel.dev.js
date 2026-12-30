var __defProp = Object.defineProperty;
var __name = (target, value) => __defProp(target, "name", { value, configurable: true });
import { jsxDEV } from "react/jsx-dev-runtime";
/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * What the last nightly validation of a schema found: its errors and its warnings, or that there were none.
 *
 * @module     local_servicemanager/components/schema/ValidationPanel
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import Panel from "../common/Panel";
import HealthFindings from "./HealthFindings";
const ValidationPanel = /* @__PURE__ */ __name(({ validation, text }) => /* @__PURE__ */ jsxDEV(
  Panel,
  {
    title: text("validation_title"),
    icon: "check",
    region: "validation",
    actions: /* @__PURE__ */ jsxDEV("span", { className: "small text-body-secondary", children: validation.time }, void 0, false, {
      fileName: "public/local/servicemanager/js/esm/src/components/schema/ValidationPanel.tsx",
      lineNumber: 25,
      columnNumber: 14
    }),
    children: [
      validation.passed && /* @__PURE__ */ jsxDEV("p", { className: "mb-0", children: /* @__PURE__ */ jsxDEV("span", { className: "badge rounded-pill text-bg-success", children: text("validation_passed") }, void 0, false, {
        fileName: "public/local/servicemanager/js/esm/src/components/schema/ValidationPanel.tsx",
        lineNumber: 28,
        columnNumber: 9
      }) }, void 0, false, {
        fileName: "public/local/servicemanager/js/esm/src/components/schema/ValidationPanel.tsx",
        lineNumber: 27,
        columnNumber: 27
      }),
      (validation.groups ?? []).map((group) => /* @__PURE__ */ jsxDEV("div", { className: "mb-3", children: [
        /* @__PURE__ */ jsxDEV("h4", { className: "h6 text-uppercase small text-body-secondary mb-2", children: group.label }, void 0, false, {
          fileName: "public/local/servicemanager/js/esm/src/components/schema/ValidationPanel.tsx",
          lineNumber: 31,
          columnNumber: 9
        }),
        /* @__PURE__ */ jsxDEV(HealthFindings, { check: {
          tone: group.tone,
          icon: group.icon,
          findings: group.findings.map((finding) => ({ label: "", text: finding.text }))
        } }, void 0, false, {
          fileName: "public/local/servicemanager/js/esm/src/components/schema/ValidationPanel.tsx",
          lineNumber: 32,
          columnNumber: 9
        })
      ] }, group.tone, true, {
        fileName: "public/local/servicemanager/js/esm/src/components/schema/ValidationPanel.tsx",
        lineNumber: 30,
        columnNumber: 47
      }))
    ]
  },
  void 0,
  true,
  {
    fileName: "public/local/servicemanager/js/esm/src/components/schema/ValidationPanel.tsx",
    lineNumber: 21,
    columnNumber: 71
  }
), "ValidationPanel");
var ValidationPanel_default = ValidationPanel;
export {
  ValidationPanel_default as default
};
//# sourceMappingURL=ValidationPanel.dev.js.map
