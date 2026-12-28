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
 */const p=(t,s,r)=>{const e=new URLSearchParams(t),a=Number(e.get("perpage")),n=Number(e.get("page")),[i,o]=[e.get("from")??"",e.get("to")??""].sort((u,g)=>u&&g?u.localeCompare(g):0);return{query:e.get("q")??"",status:e.get("status")??"",from:i,to:o,perpage:e.has("perpage")&&r.includes(a)?a:s,page:Number.isInteger(n)&&n>0?n:0}},m=(t,s)=>{const r=new URLSearchParams;t.query&&r.set("q",t.query),t.status&&r.set("status",t.status),t.from&&r.set("from",t.from),t.to&&r.set("to",t.to),t.perpage!==s&&r.set("perpage",String(t.perpage)),t.page>0&&r.set("page",String(t.page));const e=r.toString();return e?"?"+e:""},c=t=>/^\d{4}-\d{2}-\d{2}$/.test(t)&&!Number.isNaN(Date.parse(t))?t:"",f=(t,s,r)=>{if(s.status&&!s.status.split(",").includes(t.status??""))return!1;const e=c(s.from),a=c(s.to);if(e||a){const o=r(new Date(t.at*1e3));if(e&&o<e||a&&o>a)return!1}const n=s.query.toLowerCase().split(/\s+/).filter(Boolean);if(n.length===0)return!0;const i=t.texts.join(" ").toLowerCase();return n.every(o=>i.includes(o))},l=(t,s,r)=>{const e=r>0?r:Math.max(1,t.length),a=Math.max(1,Math.ceil(t.length/e)),n=Math.min(Math.max(0,s),a-1);return{rows:t.slice(n*e,(n+1)*e),page:n,pages:a,total:t.length}},b=t=>{const s={};for(const r of t){const e=r.status??"";s[e]=(s[e]??0)+1}return s};export{b as countBy,f as matches,l as paginate,p as parseState,m as stateQuery};
