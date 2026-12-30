import n from"../common/Icon";import{Fragment as o,jsx as e,jsxs as t}from"react/jsx-runtime";/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * What a health check found, one thing under another, each with the icon of the status of the check and what it is about in
 * bold.
 *
 * @module     local_servicemanager/components/schema/HealthFindings
 * @copyright  2026 Didactika.org
 * @author     Eduardo Estrada <me@e2rd0.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const i=({check:a})=>e("ul",{className:"list-unstyled d-grid gap-1 mb-0",children:a.findings.map((s,l)=>t("li",{className:"d-flex gap-2",children:[e("span",{className:`text-${a.tone}`,children:e(n,{name:a.icon})}),t("span",{children:[s.label&&t(o,{children:[e("strong",{children:s.label})," "]}),s.text]})]},l))});var m=i;export{m as default};
