<?php require __DIR__.'/layout.php'; topo('Ao vivo','carreira.php'); ?>
<div style="background:#facc15;color:#000;padding:8px;font-weight:800;text-align:center;margin-bottom:12px"></div>
<div id="av-msg" class="card"><span class="mut">Carregando partida...</span></div>

<div id="live" class="hide">
 <div class="av-grid">

  <!-- COLUNA ESQUERDA: meu jogo -->
  <div class="av-col">
   <section class="av-box">
    <div class="av-title"><span id="av-comp">Brasileirão Série A</span><span class="av-fase" id="av-fase">1º TEMPO</span></div>
    <div class="av-placar">
     <div class="av-time" id="av-casa"></div>
     <div class="av-centro">
      <div class="av-gols" id="av-gols">0 <i>x</i> 0</div>
      <div class="av-rel" id="av-rel">0'</div>
     </div>
     <div class="av-time r" id="av-fora"></div>
    </div>
    <div class="av-local" id="av-local"></div>
    <div class="av-prog"><i id="av-pg"></i><b id="av-m45"></b></div>
    <div class="av-ctrl">
     <button class="btn y" id="av-play">⏸ Pausar</button>
     <div class="av-vel" id="av-vel"><span class="mut">Velocidade</span>
      <button class="btn d s" data-v="1">1x</button><button class="btn d s" data-v="2">2x</button><button class="btn d s" data-v="4">4x</button><button class="btn d s" data-v="8">8x</button><button class="btn d s" data-v="16">MAX</button>
     </div>
     <button class="btn d" id="av-pular">⏭ Fim do tempo</button>
    </div>
    <div class="av-gol" id="av-gol"></div>
   </section>

   <section class="av-box">
    <div class="av-title"><span>Narração</span><span class="av-fase" id="av-nq"></span></div>
    <div class="av-narra" id="av-narra"></div>
   </section>
  </div>

  <!-- COLUNA DIREITA: rodada + tabela -->
  <aside class="av-col">
   <section class="av-box">
    <div class="av-title"><span>Outros jogos</span><span id="av-oq" class="av-fase"></span></div>
    <div class="av-tick" id="av-tick"><span class="mut">Os gols dos outros jogos aparecem aqui.</span></div>
    <div id="av-outros"></div>
   </section>

   <section class="av-box" id="av-tbbox">
    <div class="av-title"><span>Tabela ao vivo</span><span class="av-fase">Classificação</span></div>
    <div class="av-th"><b>#</b><i></i><span>Time</span><b>P</b><span>J</span><span>SG</span></div>
    <div class="av-tb" id="av-tb"></div>
    <div class="av-leg"><span><i class="lib"></i>G4</span><span><i class="reb"></i>Z3</span><span><i class="liv"></i>jogando agora</span><span class="mut">▲▼ posição vs. antes da rodada</span></div>
   </section>
  </aside>
 </div>

 <div class="card av-fim hide" id="av-fim"></div>
</div>

<script>
/* 1 minuto de jogo = MS[velocidade] milissegundos reais */
const MS={1:700,2:350,4:175,8:90,16:25};
const IC={GOL:'⚽',AMARELO:'🟨',VERMELHO:'🟥',LANCE:'•',SIS:'🔔'};
const RH=32; /* altura de cada linha da tabela (px) - igual no CSS */
let D,MINHA,A1,A2,N,H1,KEY,msgTimer,tkTimer;
const ROW={},POSB={},PREV={};
const ST={tick:0,playing:false,intervalo:false,fim:false,salvando:false,erro:null,speed:2};

const lsv=(k,v)=>{try{if(v===undefined)return JSON.parse(localStorage.getItem(k));if(v===null)localStorage.removeItem(k);else localStorage.setItem(k,JSON.stringify(v))}catch(e){return null}};

/* tick -> texto do relógio (com acréscimos: 45+2', 90+3') */
function lab(t){t=Math.ceil(t);if(t<=45)return t+"'";if(t<=H1)return '45+'+(t-45)+"'";if(t<=90+A1)return (t-A1)+"'";return '90+'+(t-90-A1)+"'"}

function placarEm(m,t){
 if(!m.live)return m.gols_casa==null?null:[m.gols_casa,m.gols_fora];
 let c=0,f=0;for(const e of m.ev){if(e.tick>t)break;if(e.tipo==='GOL'){e.clube_id===m.clube_casa_id?c++:f++}}return[c,f]}

function prep(){
 D.partidas.forEach(m=>{
  m.live=m.status!=='FINALIZADA'&&m.tem_eventos;
  m.ev=m.eventos;let c=0,f=0;
  m.ev.forEach(e=>{if(e.tipo==='GOL'){e.clube_id===m.clube_casa_id?c++:f++;e.apos=[c,f]}});
 });
 MINHA=D.partidas.find(p=>p.id===D.minha_partida_id)}

function msg(t){$('#av-msg').innerHTML='<p>'+esc(t)+'</p><br><a class="btn y" href="carreira.php">Voltar à Carreira</a>';$('#av-msg').classList.remove('hide')}

/* ---------- tabela ao vivo ---------- */
/* mesmos critérios do ranking.php: pontos, vitórias, saldo, gols pró, nome */
function cmp(a,b){return b.pts-a.pts||b.v-a.v||(b.gp-b.gc)-(a.gp-a.gc)||b.gp-a.gp||a.clube.localeCompare(b.clube)}

function iniTabela(){
 const base=D.tabela_base||[];
 if(!base.length){$('#av-tbbox').classList.add('hide');return}
 [...base].sort(cmp).forEach((c,i)=>POSB[c.clube_id]=i+1);
 const box=$('#av-tb');box.innerHTML='';box.style.height=(base.length*RH)+'px';
 base.forEach(c=>{
  const r=document.createElement('div');r.className='av-tr';
  r.innerHTML=`<b class="p"></b><i class="mv"></i><span class="tm">${crest(c.sigla,18)}<span class="nm">${esc(c.clube)}</span><em class="lv"></em></span><b class="pt"></b><span class="j"></span><span class="sg"></span>`;
  r.style.top=((POSB[c.clube_id]-1)*RH)+'px';
  box.appendChild(r);ROW[c.clube_id]=r})}

/* tabela no minuto t = base + todos os jogos da rodada com o placar daquele minuto */
function tabela(t){
 const T={};(D.tabela_base||[]).forEach(c=>T[c.clube_id]={...c,live:false});
 const aplica=(id,gp,gc,vivo)=>{const o=T[id];if(!o)return;o.j++;o.gp+=gp;o.gc+=gc;
  if(gp>gc){o.v++;o.pts+=3}else if(gp===gc){o.e++;o.pts++}else o.d++;if(vivo)o.live=true};
 D.partidas.forEach(m=>{
  if(!m.tem_eventos)return;            /* jogo sem eventos já está na base */
  const s=placarEm(m,t);if(!s)return;
  const vivo=m.live&&t<N;
  aplica(m.clube_casa_id,s[0],s[1],vivo);aplica(m.clube_fora_id,s[1],s[0],vivo)});
 return Object.values(T).sort(cmp)}

function desenhaTabela(){
 if(!(D.tabela_base||[]).length)return;
 const L=tabela(ST.tick),n=L.length;
 L.forEach((c,i)=>{
  const r=ROW[c.clube_id];if(!r)return;const pos=i+1;
  r.style.top=(i*RH)+'px';
  r.querySelector('.p').textContent=pos;
  const d=POSB[c.clube_id]-pos,mv=r.querySelector('.mv');
  mv.textContent=d>0?'▲'+d:d<0?'▼'+(-d):'–';mv.className='mv '+(d>0?'up':d<0?'dn':'');
  r.querySelector('.pt').textContent=c.pts;r.querySelector('.j').textContent=c.j;
  const sg=c.gp-c.gc;r.querySelector('.sg').textContent=(sg>0?'+':'')+sg;
  r.classList.toggle('eu',c.clube_id===D.meu_clube_id);
  r.classList.toggle('vivo',c.live);
  r.classList.toggle('z-lib',n>=8&&pos<=4);
  r.classList.toggle('z-reb',n>=8&&pos>n-3);
  if(PREV[c.clube_id]!==undefined&&PREV[c.clube_id]!==pos){r.classList.remove('mudou');void r.offsetWidth;r.classList.add('mudou')}
  PREV[c.clube_id]=pos});
 return L}

/* ---------- desenho ---------- */
function faseTxt(){if(ST.fim)return'FIM DE JOGO';if(ST.intervalo)return'INTERVALO';if(ST.tick===0&&!ST.playing)return'PRÉ-JOGO';return ST.tick<=H1?'1º TEMPO':'2º TEMPO'}

/* gols (agrupados por jogador) e cartões de um clube, até o minuto atual */
function evsTime(clubeId){
 const g={},c=[];
 MINHA.ev.forEach(e=>{
  if(e.tick>ST.tick||e.clube_id!==clubeId)return;
  if(e.tipo==='GOL')(g[e.jogador]=g[e.jogador]||[]).push(lab(e.tick));
  else if(e.tipo==='AMARELO'||e.tipo==='VERMELHO')c.push(IC[e.tipo]+' '+e.jogador+' '+lab(e.tick))});
 return Object.entries(g).map(([n,m])=>'⚽ '+n+' '+m.join(', ')).concat(c).map(x=>`<div>${esc(x)}</div>`).join('')}

function narra(){
 const L=[{t:0,o:0,k:'SIS',x:`Apito inicial! ${MINHA.clube_casa} x ${MINHA.clube_fora}.`}];
 MINHA.ev.forEach(e=>{if(e.tick<=ST.tick)L.push({t:e.tick,o:1,k:e.tipo,x:e.texto,mine:e.clube_id===D.meu_clube_id})});
 if(ST.tick>=H1)L.push({t:H1,o:2,k:'SIS',x:'Fim do primeiro tempo.'});
 if(ST.tick>H1)L.push({t:H1+.5,o:0,k:'SIS',x:'Começa o segundo tempo!'});
 if(ST.tick>=N)L.push({t:N,o:2,k:'SIS',x:'Fim de jogo!'});
 L.sort((a,b)=>b.t-a.t||b.o-a.o);
 $('#av-nq').textContent=L.length+' lances';
 return L.map(l=>`<div class="av-ln k-${l.k}${l.k==='GOL'?(l.mine?' mine':' opp'):''}"><b>${l.k==='SIS'&&l.t===0?'':lab(l.t)}</b><span class="ic">${IC[l.k]||'•'}</span><p>${esc(l.x)}</p></div>`).join('')}

function render(){
 const m=MINHA,p=placarEm(m,ST.tick)||[0,0];
 const meuCasa=m.clube_casa_id===D.meu_clube_id,meuFora=m.clube_fora_id===D.meu_clube_id;
 $('#av-casa').innerHTML=`${crest(m.sigla_casa,64)}<b class="${meuCasa?'eu':''}">${esc(m.clube_casa)}</b><div class="av-evs">${evsTime(m.clube_casa_id)}</div>`;
 $('#av-fora').innerHTML=`${crest(m.sigla_fora,64)}<b class="${meuFora?'eu':''}">${esc(m.clube_fora)}</b><div class="av-evs">${evsTime(m.clube_fora_id)}</div>`;
 $('#av-gols').innerHTML=`${p[0]} <i>x</i> ${p[1]}`;
 $('#av-rel').textContent=ST.fim?'FIM':(ST.intervalo?'INT':lab(ST.tick));
 $('#av-fase').textContent=faseTxt();
 if(ST.fim)$('#av-gol').classList.remove('show');
 $('#av-local').textContent=m.local||'';
 $('#av-pg').style.width=(ST.tick/N*100)+'%';
 $('#av-m45').style.left=(H1/N*100)+'%';
 $('#av-narra').innerHTML=narra();

 /* outros jogos */
 const outros=D.partidas.filter(x=>x.id!==m.id);
 $('#av-oq').textContent=outros.length+' jogo'+(outros.length===1?'':'s');
 $('#av-outros').innerHTML=outros.map(o=>{
  const s=placarEm(o,ST.tick),txt=s?`${s[0]} x ${s[1]}`:'- x -',chave=s?s.join('-'):'';
  const flash=o.prev!==undefined&&o.prev!==chave&&s?' flash':'';o.prev=chave;
  const st=!o.live?(o.status==='FINALIZADA'?'ENC.':'—'):(ST.tick>=N?'ENC.':(ST.intervalo?'INT':lab(ST.tick)));
  return `<div class="av-jg${flash}"><span class="cell">${crest(o.sigla_casa,22)}<b>${esc(o.clube_casa)}</b></span><span class="av-sc">${txt}</span><span class="cell r"><b>${esc(o.clube_fora)}</b>${crest(o.sigla_fora,22)}</span><small class="mut">${st}</small></div>`}).join('')||'<p class="mut" style="padding:10px">Sem outros jogos nesta rodada.</p>';

 desenhaTabela();

 /* controles */
 const play=$('#av-play');
 play.classList.toggle('hide',ST.fim);
 play.textContent=ST.playing?'⏸ Pausar':(ST.intervalo?'▶ Começar 2º tempo':(ST.tick===0?'▶ Iniciar':'▶ Continuar'));
 $('#av-pular').disabled=ST.fim||ST.intervalo;
 $$('#av-vel [data-v]').forEach(b=>b.classList.toggle('on',+b.dataset.v===ST.speed));
 renderFim()}

function renderFim(){
 const box=$('#av-fim');
 if(!ST.fim){box.classList.add('hide');return}
 box.classList.remove('hide');
 if(ST.erro){box.innerHTML=`<p class="msg">${esc(ST.erro)}</p><button class="btn y" id="av-retry">Tentar salvar de novo</button>`;$('#av-retry').onclick=encerrar;return}
 if(ST.salvando){box.innerHTML='<span class="mut">Salvando resultado da rodada...</span>';return}
 const m=MINHA,p=placarEm(m,N)||[0,0];
 const meu=m.clube_casa_id===D.meu_clube_id?p[0]:p[1],eles=m.clube_casa_id===D.meu_clube_id?p[1]:p[0];
 const r=meu>eles?['Vitória!','hl']:meu<eles?['Derrota','msg']:['Empate','mut'];
 const pos=tabela(N).findIndex(c=>c.clube_id===D.meu_clube_id)+1;
 box.innerHTML=`<div class="row sp" style="flex-wrap:wrap;gap:14px"><div><h3 class="${r[1]}" style="font-size:22px">${r[0]}</h3><span class="mut">${esc(m.clube_casa)} ${p[0]} x ${p[1]} ${esc(m.clube_fora)} · Rodada ${D.rodada}${pos?' · Você está em '+pos+'º na tabela':''}</span></div>
  <div class="row" style="flex-wrap:wrap"><a class="btn y" href="carreira.php">Voltar à Carreira</a><a class="btn d" href="classificacao.php">Ver classificação</a><a class="btn d" href="partidas.php">Ver partidas</a></div></div>`}

/* ---------- avisos de gol ---------- */
function golFlash(e){
 const g=$('#av-gol');g.className='av-gol show '+(e.clube_id===D.meu_clube_id?'mine':'opp');
 g.textContent='GOOOL! '+(e.jogador||'');clearTimeout(msgTimer);msgTimer=setTimeout(()=>g.classList.remove('show'),2600)}

function tickerGol(m,e){
 const t=$('#av-tick');
 t.innerHTML=`<b>⚽ GOL</b> ${esc(m.sigla_casa)} <b>${e.apos[0]} x ${e.apos[1]}</b> ${esc(m.sigla_fora)} · ${esc(e.jogador||'')} <small>${lab(e.tick)}</small>`;
 t.classList.add('show');clearTimeout(tkTimer);tkTimer=setTimeout(()=>t.classList.remove('show'),4500)}

/* ---------- relógio ---------- */
function avancar(quieto){
 ST.tick++;lsv(KEY,ST.tick);
 if(!quieto)D.partidas.forEach(m=>m.ev.forEach(e=>{
  if(e.tick!==ST.tick||e.tipo!=='GOL')return;
  if(m.id===MINHA.id)golFlash(e);else if(m.live)tickerGol(m,e)}));
 if(ST.tick===H1){ST.playing=false;ST.intervalo=true}
 else if(ST.tick>=N){ST.playing=false;encerrar()}}

function pular(){
 if(ST.fim||ST.intervalo)return;
 const alvo=ST.tick<H1?H1:N;
 while(ST.tick<alvo)avancar(true);
 render()}

async function encerrar(){
 ST.fim=true;ST.playing=false;ST.salvando=true;ST.erro=null;render();
 try{
  D=await api('ao_vivo/finalizar.php',{method:'POST',body:{partida_id:D.minha_partida_id}});
  prep();lsv(KEY,null);
 }catch(e){ST.erro=e.message||'Não foi possível salvar o resultado.'}
 ST.salvando=false;render()}

let last=performance.now(),acc=0;
setInterval(()=>{
 const now=performance.now(),dt=now-last;last=now;
 if(!D||!ST.playing){acc=0;return}
 acc+=dt;
 let n=Math.min(200,Math.floor(acc/MS[ST.speed]));
 if(n<1)return;
 acc-=n*MS[ST.speed];
 while(n>0){
  if(!ST.playing)break;
  avancar();
  n--;
 }
 render();
},40);

$('#av-play').onclick=()=>{
 if(ST.fim)return;
 if(ST.intervalo){ST.intervalo=false;ST.playing=true}else ST.playing=!ST.playing;
 render()};
$('#av-vel').onclick=e=>{const b=e.target.closest('[data-v]');if(!b)return;ST.speed=+b.dataset.v;lsv('ng_live_vel',ST.speed);render()};
$('#av-pular').onclick=pular;
document.addEventListener('keydown',e=>{if(e.code==='Space'&&!e.target.closest('input,select,textarea,button')){e.preventDefault();$('#av-play').click()}});

/* ---------- início ---------- */
(async()=>{
 await header();
 const id=+new URLSearchParams(location.search).get('partida');
 if(!id)return msg('Partida não informada.');
 try{D=await api('ao_vivo/iniciar.php',{method:'POST',body:{partida_id:id}})}
 catch(e){return msg(e.message)}
 [A1,A2]=D.acrescimos;N=D.total_ticks;H1=45+A1;KEY='ng_live_'+id;
 prep();iniTabela();
 const v=lsv('ng_live_vel');if(MS[v])ST.speed=v;

 $('#av-comp').textContent='Brasileirão Série A · Rodada '+D.rodada;
 $('#av-msg').classList.add('hide');$('#live').classList.remove('hide');

 if(MINHA.status==='FINALIZADA'){ST.tick=N;ST.fim=true}
 else{
  const salvo=Math.max(0,Math.min(N,parseInt(lsv(KEY))||0));
  ST.tick=salvo;
  if(salvo>=N){render();return encerrar()}
  if(salvo===0)ST.playing=true;           // partida nova: já começa rolando
  else if(salvo===H1)ST.intervalo=true;   // voltou no intervalo
  /* voltou no meio do jogo: fica pausado, é só apertar Continuar */
 }
 render()})();
</script>
<?php rodape();