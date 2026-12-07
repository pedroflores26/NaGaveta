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
    try{const c=(await api('carreira/atual.php')).carreira;window.EQUIPE={id:c.equipe_id,saldo:c.saldo}}catch(e){window.EQUIPE=null}
    const sd=$('#saldo');if(sd)sd.textContent=brl(EQUIPE?EQUIPE.saldo:0);
    return m.usuario}catch(err){}}
async function carreira(){try{return (await api('carreira/atual.php')).carreira}catch(e){
  const m=$('#main-msg')||$('main');m.insertAdjacentHTML('afterbegin','<div class="card msg">'+esc(e.message)+'</div>');return null}}
async function sair(){await api('logout.php',{method:'POST'});location.href='index.php'}
