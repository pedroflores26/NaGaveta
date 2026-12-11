<?php require __DIR__.'/inc/layout.php'; topo('Partidas','partidas.php'); ?>

<!-- Jogo do meu time, em destaque -->
<div class="card jogo-hero" id="hero"><span class="mut">Carregando sua partida...</span></div>

<div class="grid g2" style="margin-top:16px">
 <div class="card"><div class="row sp"><h3>Brasileirão Série A</h3><div class="row"><button class="btn d s" id="pv">◀</button><b id="rn"></b><button class="btn d s" id="nx">▶</button></div></div><div id="l"></div></div>
<div class="card"><div class="row sp"><h3>Copa do Brasil</h3><span id="cs"></span></div><div id="cp"></div></div></div>
<script>
let P=[],R=1,MAX=1,TID,C;
const FS=[['QUARTAS','Quartas de final',4],['SEMIFINAL','Semifinal',2],['FINAL','Final',1]];

/* ---------- Copa do Brasil (igual ao que já existia) ---------- */
async function copa(){const d=await api('copa/listar.php',{query:{temporada_id:TID}});
 $('#cs').innerHTML=d.proxima?`<a class="btn y s" href="ao_vivo.php?partida=${d.proxima.id}">▶ Jogar ${esc(d.proxima.fase_nome)}</a>`:(d.copa.status==='FINALIZADA'?'<span class="mut">Encerrada</span>':'<span class="mut">Seu clube não está mais na Copa</span>'); $('#cp').innerHTML=(d.copa.campeao_id?'<p class="hl">🏆 Campeão: '+esc(d.confrontos.find(c=>c.fase==='FINAL').vencedor_id===d.confrontos.find(c=>c.fase==='FINAL').clube_casa_id?d.confrontos.find(c=>c.fase==='FINAL').clube_casa:d.confrontos.find(c=>c.fase==='FINAL').clube_fora)+'</p>':'')+
 FS.map(([f,n,q])=>{const L=d.confrontos.filter(c=>c.fase===f);return `<p class="mut" style="margin:14px 0 4px">${n.toUpperCase()}</p>`+(L.length?L.map(c=>`<div class="match" style="grid-template-columns:1fr auto 1fr"><span class="cell">${crest(c.sigla_casa,26)}<b${c.vencedor_id===c.clube_casa_id?' class="hl"':''}>${esc(c.clube_casa)}</b></span><span class="sc">${c.gols_casa??'-'} x ${c.gols_fora??'-'}${c.penaltis_casa!==null?`<br><small class="mut">pên. ${c.penaltis_casa}-${c.penaltis_fora}</small>`:''}</span><span class="cell" style="justify-content:flex-end"><b${c.vencedor_id===c.clube_fora_id?' class="hl"':''}>${esc(c.clube_fora)}</b>${crest(c.sigla_fora,26)}</span></div>`).join(''):'<div class="mut">A definir</div>')}).join('')}
$('#cs').onclick=async()=>{try{await api('copa/simular.php',{method:'POST',body:{temporada_id:TID}});copa()}catch(e){alert(e.message)}};

/* ---------- jogo do meu time (grande) ---------- */
function minha(){
 return P.filter(p=>p.status!=='FINALIZADA'&&(p.clube_casa_id===C.clube_id||p.clube_fora_id===C.clube_id))
  .sort((a,b)=>a.rodada-b.rodada||String(a.data_hora).localeCompare(String(b.data_hora)))[0]}

function hero(){
 const n=minha(),box=$('#hero');
 if(!n){box.innerHTML='<h3>Temporada concluída</h3><p class="mut">Não há mais partidas do seu time para jogar nesta temporada.</p>';return}
 const emAndamento=n.status==='EM_ANDAMENTO';
 box.innerHTML=`
  <div class="jh-top"><span class="jh-tag">Brasileirão Série A · Rodada ${n.rodada}</span><span class="mut">${emAndamento?'Partida em andamento':esc(n.data_hora||'')}</span></div>
  <div class="jh-placar">
   <div class="jh-time">${crest(n.sigla_casa,110)}<b class="${n.clube_casa_id===C.clube_id?'eu':''}">${esc(n.clube_casa)}</b><small class="mut">Mandante</small></div>
   <div class="jh-x">X</div>
   <div class="jh-time">${crest(n.sigla_fora,110)}<b class="${n.clube_fora_id===C.clube_id?'eu':''}">${esc(n.clube_fora)}</b><small class="mut">Visitante</small></div>
  </div>
  ${n.local_partida?`<p class="jh-local mut">${esc(n.local_partida)}</p>`:''}
  <div class="jh-acao">
   <a class="btn jh-btn" href="ao_vivo.php?partida=${n.id}">${emAndamento?'▶ CONTINUAR PARTIDA':'▶ INICIAR PARTIDA'}</a>
   <a class="mut" href="carreira.php">Ajustar escalação</a>
  </div>
  <p class="mut jh-dica">A partida usa a última escalação salva na Carreira. Os outros jogos da rodada acontecem ao vivo junto com o seu.</p>`}

/* ---------- lista do Brasileirão ---------- */
function draw(){$('#rn').textContent='Rodada '+R;$('#l').innerHTML=P.filter(p=>p.rodada===R).map(p=>{const eu=p.clube_casa_id===C.clube_id||p.clube_fora_id===C.clube_id;return `<div class="match${eu?' meu':''}"><div><span class="cell">${crest(p.sigla_casa,22)}<b>${esc(p.clube_casa)}</b></span><span class="cell" style="margin-top:4px">${crest(p.sigla_fora,22)}<b>${esc(p.clube_fora)}</b></span></div><div class="sc">${p.gols_casa??'-'}<br>${p.gols_fora??'-'}</div><span class="mut">${p.status==='FINALIZADA'?'Encerrado':esc(p.data_hora)}</span><span></span></div>`}).join('')||'<p class="mut">Sem jogos.</p>'}

(async()=>{await header();C=await carreira();if(!C||!C.temporada_id)return;
 TID=C.temporada_id;copa();
 P=(await api('agenda/listar.php',{query:{temporada_id:C.temporada_id}})).partidas;MAX=Math.max(1,...P.map(p=>p.rodada));
 const a=P.find(p=>p.status!=='FINALIZADA');R=a?a.rodada:MAX;hero();draw()})();
$('#pv').onclick=()=>{R=Math.max(1,R-1);draw()};$('#nx').onclick=()=>{R=Math.min(MAX,R+1);draw()};
</script>
<?php rodape();