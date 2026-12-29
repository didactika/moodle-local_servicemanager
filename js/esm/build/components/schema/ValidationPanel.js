import l from"../common/Panel";import o from"./HealthFindings";import{jsx as e,jsxs as n}from"react/jsx-runtime";/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * What the last nightly validation of a schema found: its errors and its warnings, or that there were none.
 *
 * @module     local_servicemanager/components/schema/ValidationPanel
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const d=({validation:t,text:i})=>n(l,{title:i("validation_title"),icon:"check",region:"validation",actions:e("span",{className:"small text-body-secondary",children:t.time}),children:[t.passed&&e("p",{className:"mb-0",children:e("span",{className:"badge rounded-pill text-bg-success",children:i("validation_passed")})}),(t.groups??[]).map(a=>n("div",{className:"mb-3",children:[e("h4",{className:"h6 text-uppercase small text-body-secondary mb-2",children:a.label}),e(o,{check:{tone:a.tone,icon:a.icon,findings:a.findings.map(s=>({label:"",text:s.text}))}})]},a.tone))]});var p=d;export{p as default};
