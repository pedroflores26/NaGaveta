<?php require __DIR__.'/inc/layout.php'; topo('Partidas','partidas.php'); ?>
<div class="grid g2">
 <div class="card"><div class="row sp"><h3>Brasileirão Série A</h3><div class="row"><button class="btn d s" id="pv">◀</button><b id="rn"></b><button class="btn d s" id="nx">▶</button></div></div><div id="l"></div></div>
 <div class="card"><div class="row sp"><h3>Copa do Brasil</h3><button class="btn y s" id="cs">Simular fase</button></div><div id="cp"></div></div>
</div>
<script>
let P=[],R=1,MAX=1,TID;
const FS=[['QUARTAS','Quartas de final',4],['SEMIFINAL','Semifinal',2],['FINAL','Final',1]];
async function copa(){const d=await api('copa/listar.php',{query:{temporada_id:TID}});
 $('#cs').disabled=d.copa.status==='FINALIZADA';
 $('#cp').innerHTML=(d.copa.campeao_id?'<p class="hl">🏆 Campeão: '+esc(d.confrontos.find(c=>c.fase==='FINAL').vencedor_id===d.confrontos.find(c=>c.fase==='FINAL').clube_casa_id?d.confrontos.find(c=>c.fase==='FINAL').clube_casa:d.confrontos.find(c=>c.fase==='FINAL').clube_fora)+'</p>':'')+
 FS.map(([f,n,q])=>{const L=d.confrontos.filter(c=>c.fase===f);return `<p class="mut" style="margin:14px 0 4px">${n.toUpperCase()}</p>`+(L.length?L.map(c=>`<div class="match" style="grid-template-columns:1fr auto 1fr"><span class="cell">${crest(c.sigla_casa,26)}<b${c.vencedor_id===c.clube_casa_id?' class="hl"':''}>${esc(c.clube_casa)}</b></span><span class="sc">${c.gols_casa??'-'} x ${c.gols_fora??'-'}${c.penaltis_casa!==null?`<br><small class="mut">pên. ${c.penaltis_casa}-${c.penaltis_fora}</small>`:''}</span><span class="cell" style="justify-content:flex-end"><b${c.vencedor_id===c.clube_fora_id?' class="hl"':''}>${esc(c.clube_fora)}</b>${crest(c.sigla_fora,26)}</span></div>`).join(''):'<div class="mut">A definir</div>')}).join('')}
$('#cs').onclick=async()=>{try{await api('copa/simular.php',{method:'POST',body:{temporada_id:TID}});copa()}catch(e){alert(e.message)}};
function draw(){$('#rn').textContent='Rodada '+R;$('#l').innerHTML=P.filter(p=>p.rodada===R).map(p=>`<div class="match"><div><span class="cell">${crest(p.sigla_casa,22)}<b>${esc(p.clube_casa)}</b></span><span class="cell" style="margin-top:4px">${crest(p.sigla_fora,22)}<b>${esc(p.clube_fora)}</b></span></div><div class="sc">${p.gols_casa??'-'}<br>${p.gols_fora??'-'}</div><span class="mut">${p.status==='FINALIZADA'?'Encerrado':esc(p.data_hora)}</span><span></span></div>`).join('')||'<p class="mut">Sem jogos.</p>'}
(async()=>{await header();const c=await carreira();if(!c||!c.temporada_id)return;
 TID=c.temporada_id;copa();
 P=(await api('agenda/listar.php',{query:{temporada_id:c.temporada_id}})).partidas;MAX=Math.max(1,...P.map(p=>p.rodada));
 const a=P.find(p=>p.status!=='FINALIZADA');R=a?a.rodada:MAX;draw()})();
$('#pv').onclick=()=>{R=Math.max(1,R-1);draw()};$('#nx').onclick=()=>{R=Math.min(MAX,R+1);draw()};
</script>
<?php rodape();
