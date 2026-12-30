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
 */const p=(t,r,n)=>{const e=new URLSearchParams(t),a=Number(e.get("perpage")),s=Number(e.get("page")),[i,o]=[e.get("from")??"",e.get("to")??""].sort((u,g)=>u&&g?u.localeCompare(g):0);return{query:e.get("q")??"",status:e.get("status")??"",validation:e.get("validation")??"",from:i,to:o,perpage:e.has("perpage")&&n.includes(a)?a:r,page:Number.isInteger(s)&&s>0?s:0}},l=(t,r)=>{const n=new URLSearchParams;t.query&&n.set("q",t.query),t.status&&n.set("status",t.status),t.validation&&n.set("validation",t.validation),t.from&&n.set("from",t.from),t.to&&n.set("to",t.to),t.perpage!==r&&n.set("perpage",String(t.perpage)),t.page>0&&n.set("page",String(t.page));const e=n.toString();return e?"?"+e:""},c=t=>/^\d{4}-\d{2}-\d{2}$/.test(t)&&!Number.isNaN(Date.parse(t))?t:"",m=(t,r,n)=>{if(r.status&&!r.status.split(",").includes(t.status??"")||r.validation&&!r.validation.split(",").includes(t.validation??""))return!1;const e=c(r.from),a=c(r.to);if(e||a){const o=n(new Date(t.at*1e3));if(e&&o<e||a&&o>a)return!1}const s=r.query.toLowerCase().split(/\s+/).filter(Boolean);if(s.length===0)return!0;const i=t.texts.join(" ").toLowerCase();return s.every(o=>i.includes(o))},f=(t,r,n)=>{const e=n>0?n:Math.max(1,t.length),a=Math.max(1,Math.ceil(t.length/e)),s=Math.min(Math.max(0,r),a-1);return{rows:t.slice(s*e,(s+1)*e),page:s,pages:a,total:t.length}},d=t=>{const r={};for(const n of t){const e=n.status??"";r[e]=(r[e]??0)+1}return r};export{d as countBy,m as matches,f as paginate,p as parseState,l as stateQuery};
