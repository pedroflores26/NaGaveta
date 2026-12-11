async function api(path,{method='GET',body,query}={}){
  const q=query?'?'+new URLSearchParams(query):'';
  const r=await fetch(path+q,{method,credentials:'same-origin',headers:body?{'Content-Type':'application/json'}:{},body:body?JSON.stringify(body):undefined});
  let d={};try{d=await r.json()}catch(e){}
  if(r.status===401&&document.body.dataset.auth!=='public'){location.href='index.php';throw new Error('Não autenticado.')}
  if(!r.ok||d.sucesso===false){const e=new Error(d.erro||'Erro inesperado.');e.status=r.status;throw e}
  return d}
const $=(s,r=document)=>r.querySelector(s),$$=(s,r=document)=>[...r.querySelectorAll(s)];
const brl=v=>'R$ '+Number(v).toLocaleString('pt-BR',{minimumFractionDigits:2});
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
async function header(){
  try{const m=await api('me.php');
    const a=$('#av');if(a)a.textContent=m.usuario.nome.split(' ').map(p=>p[0]).slice(0,2).join('').toUpperCase();
       try{const c=(await api('carreira/atual.php')).carreira;window.EQUIPE={id:c.equipe_id,saldo:c.saldo};const tp=$('#temp');if(tp&&c.numero){tp.textContent='Temporada '+c.numero+' · '+c.ano;tp.style.display=''}}catch(e){window.EQUIPE=null}
    const sd=$('#saldo');if(sd)sd.textContent=brl(EQUIPE?EQUIPE.saldo:0);
    return m.usuario}catch(err){}}
async function carreira(){try{return (await api('carreira/atual.php')).carreira}catch(e){
  const m=$('#main-msg')||$('main');m.insertAdjacentHTML('afterbegin','<div class="card msg">'+esc(e.message)+'</div>');return null}}
async function sair(){await api('logout.php',{method:'POST'});location.href='index.php'}                  
const CORES={FLA:['#c8102e','#111111'],COR:['#ffffff','#111111'],PAL:['#006437','#ffffff'],SAO:['#e30613','#111111'],SAN:['#ffffff','#111111'],VAS:['#111111','#ffffff'],FLU:['#7a1631','#00873e'],BOT:['#111111','#ffffff'],GRE:['#0d80bf','#111111'],INT:['#e30613','#ffffff'],CRU:['#1e4fa3','#ffffff'],CAM:['#111111','#ffffff']};
const hex=h=>{h=h.replace('#','');if(h.length===3)h=h.split('').map(c=>c+c).join('');return h};
const ink=h=>{h=hex(h);const l=(.299*parseInt(h.slice(0,2),16)+.587*parseInt(h.slice(2,4),16)+.114*parseInt(h.slice(4,6),16))/255;return l>.6?'#111111':'#ffffff'};
const cores=s=>CORES[s]||['#334155','#ffffff'];
let CUID=0;
function crest(sg,w=40){sg=sg||'';const [a,b]=cores(sg),id='cr'+(++CUID),P='M25 2 L47 8 V28 Q47 46 25 54 Q3 46 3 28 V8Z';
 return `<svg class="crest" width="${w}" height="${Math.round(w*1.12)}" viewBox="0 0 50 56"><defs><clipPath id="${id}"><path d="${P}"/></clipPath></defs><g clip-path="url(#${id})"><rect width="50" height="56" fill="${a}"/><rect y="21" width="50" height="14" fill="${b}"/></g><path d="${P}" fill="none" stroke="#fff" stroke-opacity=".9" stroke-width="2.5"/><text x="25" y="32" text-anchor="middle" font-size="${sg.length>3?8:11}" font-weight="900" font-family="Inter,system-ui,sans-serif" fill="${ink(b)}">${esc(sg)}</text></svg>`}
