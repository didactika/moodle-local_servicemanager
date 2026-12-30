import{useCallback as r,useEffect as d,useRef as m,useState as l}from"react";import{parseState as S,stateQuery as f}from"../lib/listing";/**
 * This file is part of Moodle - https://moodle.org/
 * Moodle is free software under the GNU General Public License, version 3 or later.
 *
 * What the person asked of a list, kept in the address of the page so that a refresh or a shared link shows the same list.
 *
 * Changing the state filters the list at once and never reloads the page; the address follows a moment later.
 *
 * @module     local_servicemanager/hooks/useListState
 * @copyright  2026 Didactika.org
 * @author     Hector Arrechea <hectorlazaroarrechea@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */const L=300,y=(t,a)=>{const[e,n]=l(()=>S(window.location.search,t,a)),o=m(void 0);d(()=>(window.clearTimeout(o.current),o.current=window.setTimeout(()=>{const s=window.location.pathname+f(e,t)+window.location.hash;window.history.replaceState(window.history.state,"",s)},L),()=>window.clearTimeout(o.current)),[e,t]);const i=r(s=>{n(w=>({...w,page:0,...s}))},[]),u=r(()=>{n({query:"",status:"",validation:"",from:"",to:"",perpage:t,page:0})},[t]),c=(e.from?1:0)+(e.to?1:0);return{state:e,set:i,reset:u,extras:c}};export{y as useListState};
