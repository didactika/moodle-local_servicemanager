/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * The usual periods of a filter of dates, counted from a day.
 *
 * @module     local_servicemanager/ds/dates
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const n=t=>{const e=String(t.getMonth()+1).padStart(2,"0"),r=String(t.getDate()).padStart(2,"0");return`${t.getFullYear()}-${e}-${r}`},m=t=>{const e={year:"numeric",month:"2-digit",day:"2-digit"};let r;try{r=new Intl.DateTimeFormat("en-CA",{...e,timeZone:t})}catch(o){if(!(o instanceof RangeError))throw o;r=new Intl.DateTimeFormat("en-CA",e)}return o=>{const a=Object.fromEntries(r.formatToParts(o).map(s=>[s.type,s.value]));return`${a.year}-${a.month}-${a.day}`}},i=(t,e=new Date)=>m(t)(e),g=t=>{const[e,r,o]=i(t).split("-").map(Number);return new Date(e,r-1,o)},D=t=>{const e=r=>new Date(t.getFullYear(),t.getMonth(),t.getDate()-r);return[{key:"today",from:n(t),to:n(t)},{key:"week",from:n(e(6)),to:n(t)},{key:"month",from:n(new Date(t.getFullYear(),t.getMonth(),1)),to:n(t)},{key:"last30",from:n(e(29)),to:n(t)}]};export{D as datePresets,m as dayFormatter,i as dayIn,n as isoDay,g as todayIn};
