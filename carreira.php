<?php require __DIR__.'/inc/layout.php'; topo('Carreira','carreira.php'); ?>
<div id="novo" class="card hide"><h3>Nova carreira</h3><p class="mut">Escolha o clube que você vai comandar.</p>
 <label>Nome do save</label><input id="save" value="Minha carreira" maxlength="100" style="max-width:300px">
 <div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(160px,1fr));margin-top:14px" id="cb"></div></div>

<div id="jogo" class="hide">
 <div class="banner" id="bn">
  <div id="bcrest"></div>
  <div><span class="mut" id="eq"></span><h2 id="eqn"></h2></div>
  <div class="stats">
   <div class="stat"><small>Força do XI</small><b class="hl" id="ov">—</b></div>
   <div class="stat"><small>Escalados</small><b id="qt">—</b></div>
   <div class="stat"><small>Saldo</small><b id="sd">—</b></div>
   <div class="stat"><small>Forma</small><b id="fb">—</b></div>
   <div class="stat"><small>Química</small><b id="qm">—</b></div>
  </div>
 </div>

 <div class="grid g3">
  <div class="card">
   <div class="row sp"><h3>Escalação</h3><select id="fm" style="width:130px"></select></div>
   <div class="campo"><i class="mk mid"></i><i class="mk circ"></i><i class="mk ga"></i><i class="mk gb"></i><i class="mk pa"></i><i class="mk pb"></i><div id="pl"></div></div>
   <div class="row" style="justify-content:space-between;margin-top:12px;flex-wrap:wrap">
    <span class="mut" style="font-size:12px">Clique em um jogador para trocar ou mudar o número da camisa.</span>
    <div class="row"><span class="msg" id="sm" style="color:var(--g2)"></span><button class="btn o" id="rs">Resetar time</button><button class="btn y" id="sv">Salvar escalação</button></div>
   </div>
  </div>

  <div class="col">
   <div class="card"><h3>Camisa do time</h3><p class="mut" style="margin:2px 0 12px">Personalize o uniforme. Vale para todos os jogadores.</p>
    <div class="kit"><div class="pv" id="kpv"></div>
     <div class="f">
      <div><label>Cor principal</label><input type="color" id="kp"></div>
      <div><label>Cor secundária</label><input type="color" id="ks"></div>
      <div><label>Cor do número</label><input type="color" id="kn"></div>
      <div style="grid-column:1/-1"><label>Padrão</label><select id="kpad"><option value="liso">Lisa</option><option value="listras">Listras verticais</option><option value="aros">Listras horizontais</option><option value="faixa">Faixa</option><option value="metades">Metades</option></select></div>
      <div style="grid-column:1/-1"><button class="btn o s" id="kreset">Restaurar cores do clube</button></div>
     </div></div></div>
   <div class="card"><div class="row sp"><h3>Banco de reservas</h3><span class="mut" id="bq"></span></div><div class="bench" id="bench" style="margin-top:10px"></div></div>
  </div>
 </div>

 <div class="card" style="margin-top:16px">
  <div class="row sp"><div><h3>Elenco</h3><span class="mut">Edite o número da camisa de cada jogador</span></div><input id="q" placeholder="Buscar jogador..." style="width:220px"></div>
  <div class="scroll"><table><thead><tr><th>Camisa</th><th>Nome</th><th>Posição</th><th class="n">Força</th><th class="n">Nº</th><th></th></tr></thead><tbody id="el"></tbody></table></div>
 </div>

 <div class="card" style="margin-top:16px">
 <div class="row sp" style="flex-wrap:wrap;gap:10px"><h3>Agenda</h3>
  <div class="row"><div class="tabs" id="ag-v" style="margin:0"><span class="tab on" data-v="dia">Dia</span><span class="tab" data-v="semana">Semana</span></div>
   <button class="btn d s" id="ag-p">◀</button><b id="ag-t"></b><button class="btn d s" id="ag-n">▶</button><button class="btn d s" id="ag-h">Hoje</button></div>
  <button class="btn y s" id="ag-novo">+ Nova partida</button></div>
 <div id="ag-l" style="margin-top:10px"></div>
</div>
<dialog id="adlg" style="background:var(--card);color:var(--tx);border:1px solid var(--bd);border-radius:12px;min-width:320px;max-width:380px;width:92%"><h3 id="ag-dt">Nova partida</h3>
 <label>Rodada</label><input id="ag-r" type="number" min="1" value="1">
 <label>Mandante</label><select id="ag-c"></select>
 <label>Visitante</label><select id="ag-f"></select>
 <label>Data e hora</label><input id="ag-d" type="datetime-local">
 <label>Local</label><input id="ag-loc" maxlength="150">
 <p class="msg" id="ag-m"></p>
 <div class="row"><button class="btn y s" id="ag-s">Salvar</button><button class="btn d s" onclick="adlg.close()">Cancelar</button></div></dialog>
 <div class="grid" style="grid-template-columns:1.2fr 1fr;margin-top:16px">
  <div class="card"><h3>Classificação</h3><table><thead><tr><th>#</th><th>Time</th><th class="n">Pts</th><th class="n">SG</th></tr></thead><tbody id="cl"></tbody></table><br><a class="btn y s" href="classificacao.php">Ver tabela</a></div>
  <div class="card"><h3>Próxima rodada</h3><div id="rd" class="mut" style="margin:10px 0">—</div><a class="btn" href="partidas.php">Ver partidas</a></div>
 </div>
</div>

<dialog id="dlg" style="background:var(--card);color:var(--tx);border:1px solid var(--bd);border-radius:12px;min-width:320px;max-width:380px;width:92%"><h3 id="dt"></h3><div id="dl"></div><br><button class="btn d s" onclick="dlg.close()">Fechar</button></dialog>

<style>
/* FASE 1 */
.fm{display:inline-flex;gap:3px;margin-left:6px;vertical-align:middle}
.fm i{width:10px;height:10px;border-radius:50%;display:block}
.fV{background:#22c55e}.fE{background:#94a3b8}.fD{background:#ef4444}
.carta{width:190px;margin:0 auto 14px;padding:12px 14px 16px;border-radius:14px 14px 40px 40px;color:#1a1306;text-align:center;box-shadow:0 6px 18px #0008}
.carta.ouro{background:linear-gradient(160deg,#f7e08a,#d4a63a 55%,#a97c1e)}
.carta.prata{background:linear-gradient(160deg,#f1f5f9,#b6c0cc 55%,#8794a3)}
.carta.bronze{background:linear-gradient(160deg,#e8b48a,#b87333 55%,#8a5424)}
.carta .ct{display:flex;align-items:flex-start;justify-content:space-between}
.carta .ct>div{display:flex;flex-direction:column;align-items:flex-start;gap:2px}
.carta .cov{font-size:34px;font-weight:900;line-height:1}
.carta small{font-size:12px;font-weight:800}
.carta .cnm{font-weight:900;text-transform:uppercase;font-size:15px;border-bottom:1px solid #0004;padding-bottom:6px;margin:4px 0 8px}
.carta .st{display:grid;grid-template-columns:1fr 1fr;gap:2px 12px;font-size:13px;text-align:left}
</style>
<script>
let ELENCO=[],FORM=[],F=null,LINE={},SLOT=null,KIT=null,NUM={},UID=0,SIGLA={},CUR=null;
const tipo=s=>s.replace(/\d+/g,''), last=n=>{const p=n.trim().split(/\s+/);return p[p.length-1]};
const POS={GOL:'Goleiro',ZAG:'Zagueiro',LAT:'Lateral',MEI:'Meia',ATA:'Atacante'};

/* uniforme padrão: [principal, secundária, padrão] */
const DEF={FLA:['#c8102e','#111111','aros'],COR:['#ffffff','#111111','liso'],PAL:['#006437','#ffffff','liso'],SAO:['#ffffff','#e30613','faixa'],SAN:['#ffffff','#111111','liso'],VAS:['#111111','#ffffff','faixa'],FLU:['#7a1631','#00873e','listras'],BOT:['#111111','#ffffff','listras'],GRE:['#0d80bf','#111111','listras'],INT:['#e30613','#ffffff','liso'],CRU:['#1e4fa3','#ffffff','liso'],CAM:['#111111','#ffffff','listras']};

const defKit=s=>{const d=DEF[s]||['#334155','#ffffff','liso'];return{p:d[0],s:d[1],n:ink(d[0]),pad:d[2]}};

function crest(sg,w=40){const [a,b]=cores(sg),id='cr'+(++UID),P='M25 2 L47 8 V28 Q47 46 25 54 Q3 46 3 28 V8Z';
 return `<svg class="crest" width="${w}" height="${Math.round(w*1.12)}" viewBox="0 0 50 56"><defs><clipPath id="${id}"><path d="${P}"/></clipPath></defs><g clip-path="url(#${id})"><rect width="50" height="56" fill="${a}"/><rect y="21" width="50" height="14" fill="${b}"/></g><path d="${P}" fill="none" stroke="#fff" stroke-opacity=".9" stroke-width="2.5"/><text x="25" y="32" text-anchor="middle" font-size="${sg.length>3?8:11}" font-weight="900" font-family="Inter,system-ui,sans-serif" fill="${ink(b)}">${esc(sg)}</text></svg>`}

function shirt(k,num,w=48){const id='sh'+(++UID),P='M18 4 L8 10 L2 24 L11 28 L14 22 L14 52 L46 52 L46 22 L49 28 L58 24 L52 10 L42 4 Q30 13 18 4Z';let pat='';
 if(k.pad==='listras')pat=[14,26,38].map(x=>`<rect x="${x}" y="0" width="6" height="56" fill="${k.s}"/>`).join('');
 else if(k.pad==='aros')pat=[9,21,33,45].map(y=>`<rect x="0" y="${y}" width="60" height="6" fill="${k.s}"/>`).join('');
 else if(k.pad==='faixa')pat=`<rect x="0" y="24" width="60" height="8" fill="${k.s}"/>`;
 else if(k.pad==='metades')pat=`<rect x="30" y="0" width="30" height="56" fill="${k.s}"/>`;
 const ty=(k.pad==='faixa')?45:(k.pad==='aros'?41:38);
 return `<svg class="shirt" width="${w}" height="${Math.round(w*56/60)}" viewBox="0 0 60 56"><defs><clipPath id="${id}"><path d="${P}"/></clipPath></defs><g clip-path="url(#${id})"><rect width="60" height="56" fill="${k.p}"/>${pat}<rect x="0" y="0" width="14" height="30" fill="${k.s}" opacity=".0"/><path d="M18 4 Q30 13 42 4 L40 1 Q30 8 20 1Z" fill="${k.s}"/></g><path d="${P}" fill="none" stroke="#000" stroke-opacity=".55" stroke-width="1.6"/>${num!=null?`<text x="30" y="${ty}" text-anchor="middle" font-size="19" font-weight="900" font-family="Inter,system-ui,sans-serif" fill="${k.n}" stroke="${ink(k.n)}" stroke-width="2" paint-order="stroke" stroke-linejoin="round">${num}</text>`:''}</svg>`}

const ls=(k,v)=>{try{if(v===undefined)return JSON.parse(localStorage.getItem(k));localStorage.setItem(k,JSON.stringify(v))}catch(e){return null}};
const kitKey=()=>'ng_kit_'+C.equipe_id, numKey=()=>'ng_num_'+C.equipe_id;

/* números: sugestão padrão por posição */
const PREF={GOL:[1,12,22],LAT:[2,6,16,17],ZAG:[3,4,13,14,15],MEI:[5,8,10,7,18,20,21,23],ATA:[9,11,19,77,99]};
function ensureNums(){const used=new Set(Object.values(NUM));
 for(const j of ELENCO){if(NUM[j.jogador_id])continue;let n=(PREF[j.posicao]||[]).find(x=>!used.has(x));if(!n){n=1;while(used.has(n))n++}NUM[j.jogador_id]=n;used.add(n)}
 ls(numKey(),NUM)}
function dups(){const c={};Object.values(NUM).forEach(n=>c[n]=(c[n]||0)+1);return new Set(Object.keys(c).filter(n=>c[n]>1).map(Number))}
function setNum(id,v){v=parseInt(v);if(!(v>=1&&v<=99))return false;NUM[id]=v;ls(numKey(),NUM);pitch();bench();marcarDup();return true}
function marcarDup(){const d=dups();$$('#el input.num').forEach(i=>i.classList.toggle('dup',d.has(+i.value)))}

function coords(sl){const o={},row=(a,y)=>a.forEach((s,i)=>o[s]=[(i+1)/(a.length+1)*100,y]),of=t=>sl.filter(s=>tipo(s)===t);
 row(of('GOL'),88);const lat=of('LAT'),zag=of('ZAG');row(lat.length?[lat[0],...zag,lat[1]].filter(Boolean):zag,70);
 const m=of('MEI');if(m.length>4){row(m.slice(0,2),54);row(m.slice(2),36)}else row(m,46);row(of('ATA'),14);return o}
function autoFill(force){if(force)LINE={};const ids=new Set(ELENCO.map(j=>j.jogador_id));
 for(const s in LINE)if(!ids.has(LINE[s]))delete LINE[s];
 const used=new Set(Object.values(LINE));
 for(const s of F.slots){if(LINE[s])continue;const j=ELENCO.filter(j=>j.posicao===tipo(s)&&!used.has(j.jogador_id)).sort((a,b)=>b.forca-a.forca)[0];if(j){LINE[s]=j.jogador_id;used.add(j.jogador_id)}}}
const byId=id=>ELENCO.find(x=>x.jogador_id===id);

function pitch(){const c=coords(F.slots);
 $('#pl').innerHTML=F.slots.map(s=>{const j=byId(LINE[s]);const [x,y]=c[s];
  return `<div class="jg" data-s="${s}" style="left:${x}%;top:${y}%">${j?`<span class="ov">${j.forca}</span>${shirt(KIT,NUM[j.jogador_id],50)}<b class="nm">${esc(last(j.jogador))}</b>`:`<div class="vz">+</div><b class="nm">${tipo(s)}</b>`}</div>`}).join('');
 const ps=F.slots.map(s=>byId(LINE[s])).filter(Boolean);
 $('#ov').textContent=ps.length?Math.round(ps.reduce((a,j)=>a+j.forca,0)/ps.length):'—';$('#qt').textContent=ps.length+'/'+F.slots.length;
 kitPrev()}
function bench(){const on=new Set(Object.values(LINE)),b=ELENCO.filter(j=>!on.has(j.jogador_id));$('#bq').textContent=b.length+' jogador'+(b.length===1?'':'es');
 $('#bench').innerHTML=b.map(j=>`<div class="bn" data-b="${j.jogador_id}">${shirt(KIT,NUM[j.jogador_id],42)}<b>${esc(last(j.jogador))}</b><small>${j.posicao} · ${j.forca}</small></div>`).join('')||'<span class="mut">Sem reservas. Contrate no Mercado.</span>'}
function tabela(){const q=$('#q').value.toLowerCase();
 $('#el').innerHTML=ELENCO.filter(j=>j.jogador.toLowerCase().includes(q)).map(j=>`<tr><td>${shirt(KIT,NUM[j.jogador_id],34)}</td><td>${esc(j.jogador)}</td><td>${POS[j.posicao]||j.posicao}</td><td class="n hl">${j.forca}</td><td class="n"><input class="num" type="number" min="1" max="99" data-n="${j.jogador_id}" value="${NUM[j.jogador_id]}"></td><td><button class="btn d s" data-id="${j.jogador_id}">Remover</button></td></tr>`).join('')||'<tr><td colspan=6 class="mut">Elenco vazio. Contrate no Mercado.</td></tr>';marcarDup()}
function kitPrev(){$('#kpv').innerHTML=shirt(KIT,10,86)+crest(SG,34)}
function refreshAll(){pitch();bench();tabela()}

/* editor de camisa */
function kitLoad(){$('#kp').value=KIT.p;$('#ks').value=KIT.s;$('#kn').value=KIT.n;$('#kpad').value=KIT.pad}
function kitSet(){KIT={p:$('#kp').value,s:$('#ks').value,n:$('#kn').value,pad:$('#kpad').value};ls(kitKey(),KIT);refreshAll()}
['kp','ks','kn'].forEach(i=>$('#'+i).oninput=kitSet);$('#kpad').onchange=kitSet;
$('#kreset').onclick=()=>{KIT=defKit(SG);ls(kitKey(),KIT);kitLoad();refreshAll()};

/* diálogo: trocar jogador + número */
function dlgBody(){const jid=CUR,j=byId(jid);if(!j)return;
 let h=`<div class="row" style="margin:8px 0 14px"><div id="dp">${shirt(KIT,NUM[jid],64)}</div><div><b>${esc(j.jogador)}</b><br><span class="mut">${POS[j.posicao]||j.posicao} · força ${j.forca}</span><label style="margin-top:6px">Nº da camisa</label><input class="num" id="dn" type="number" min="1" max="99" value="${NUM[jid]}"></div></div>`;
 if(SLOT){h+=`<label>Trocar jogador (${tipo(SLOT)})</label>`+listaPos(tipo(SLOT))}
 $('#dl').innerHTML=h}
function listaPos(t){return ELENCO.filter(j=>j.posicao===t).map(j=>`<button class="btn d s opt" data-j="${j.jogador_id}">${shirt(KIT,NUM[j.jogador_id],30)}<span>${esc(j.jogador)}</span><span class="f2">${j.forca}</span></button>`).join('')||'<p class="mut">Nenhum jogador nessa posição.</p>'}
$('#pl').onclick=e=>{const el=e.target.closest('.jg');if(!el)return;SLOT=el.dataset.s;CUR=LINE[SLOT]||null;
 if(CUR){$('#dt').textContent='Editar jogador'}else{$('#dt').textContent='Escolher '+(POS[tipo(SLOT)]||tipo(SLOT))}
 if(CUR)dlgBody();else $('#dl').innerHTML=listaPos(tipo(SLOT));dlg.showModal()};
$('#bench').onclick=e=>{const el=e.target.closest('.bn');if(!el)return;SLOT=null;CUR=+el.dataset.b;$('#dt').textContent='Camisa do jogador';dlgBody();dlg.showModal()};
$('#dl').onclick=e=>{const b=e.target.closest('[data-j]');if(!b)return;const id=+b.dataset.j;
 const o=Object.keys(LINE).find(k=>LINE[k]===id);if(o)LINE[o]=LINE[SLOT];LINE[SLOT]=id;if(o&&!LINE[o])delete LINE[o];dlg.close();refreshAll()};
$('#dl').oninput=e=>{if(e.target.id!=='dn')return;if(setNum(CUR,e.target.value)){$('#dp').innerHTML=shirt(KIT,NUM[CUR],64);tabela()}};
$('#el').oninput=e=>{const id=e.target.dataset.n;if(id)setNum(+id,e.target.value)};

$('#fm').onchange=()=>{F=FORM.find(f=>f.id==$('#fm').value);autoFill(true);refreshAll()};
$('#rs').onclick=()=>{autoFill(true);refreshAll()};
$('#sv').onclick=async()=>{const js=F.slots.map(s=>({posicao_campo:s,jogador_id:LINE[s],numero_camisa:NUM[LINE[s]]}));
 if(js.some(j=>!j.jogador_id))return alert('Preencha todas as posições antes de salvar.');
 const ns=js.map(j=>j.numero_camisa);if(new Set(ns).size!==ns.length)return alert('Há números de camisa repetidos na escalação.');
 try{await api('escalacao/salvar.php',{method:'POST',body:{equipe_id:C.equipe_id,formacao_id:F.id,jogadores:js}});$('#sm').textContent='Escalação salva!';setTimeout(()=>$('#sm').textContent='',2500)}catch(x){alert(x.message)}};
$('#q').oninput=tabela;
$('#el').onclick=async e=>{const id=e.target.dataset.id;if(!id||!confirm('Remover jogador do elenco?'))return;
 try{await api('elenco/dispensar.php',{method:'POST',body:{equipe_id:C.equipe_id,jogador_id:+id}});ELENCO=ELENCO.filter(j=>j.jogador_id!=id);autoFill();refreshAll();await header()}catch(x){alert(x.message)}};

 /* AGENDA */
let AG=[],AV='dia',AD=new Date(),AE=null,CL=[];
const p2=n=>String(n).padStart(2,'0'),ymd=d=>`${d.getFullYear()}-${p2(d.getMonth()+1)}-${p2(d.getDate())}`;
const agIni=()=>{const x=new Date(AD);x.setHours(0,0,0,0);if(AV==='semana')x.setDate(x.getDate()-x.getDay());return x};
function agDraw(){const a=agIni(),b=new Date(a);if(AV==='semana')b.setDate(b.getDate()+6);const A=ymd(a),B=ymd(b),f=d=>d.toLocaleDateString('pt-BR');
 $('#ag-t').textContent=AV==='dia'?a.toLocaleDateString('pt-BR',{weekday:'short',day:'2-digit',month:'2-digit',year:'numeric'}):f(a)+' – '+f(b);
 $$('#ag-v .tab').forEach(t=>t.classList.toggle('on',t.dataset.v===AV));
 const L=AG.filter(p=>{const d=p.data_hora.slice(0,10);return d>=A&&d<=B}).sort((x,y)=>x.data_hora.localeCompare(y.data_hora));
 $('#ag-l').innerHTML=L.map(p=>{const eu=p.clube_casa_id===C.clube_id||p.clube_fora_id===C.clube_id,ok=p.status==='AGENDADA';
  return `<div class="match" style="grid-template-columns:90px 1fr auto 1fr auto${eu?';background:#16301a':''}"><span class="mut">${p.data_hora.slice(8,10)}/${p.data_hora.slice(5,7)} ${p.data_hora.slice(11,16)}</span>
  <span class="cell">${crest(SIGLA[p.clube_casa_id]||'',24)}<b>${esc(p.clube_casa)}</b></span><span class="sc">${p.gols_casa??'-'} x ${p.gols_fora??'-'}</span>
  <span class="cell" style="justify-content:flex-end"><b>${esc(p.clube_fora)}</b>${crest(SIGLA[p.clube_fora_id]||'',24)}</span>
  <span class="row">${ok?`<button class="btn d s" data-e="${p.id}">Editar</button><button class="btn d s" data-x="${p.id}">Excluir</button>`:'<span class="mut">Encerrada</span>'}</span></div>`}).join('')||'<p class="mut">Nenhuma partida neste período.</p>'}
async function agLoad(){AG=(await api('agenda/listar.php',{query:{temporada_id:C.temporada_id}})).partidas;agDraw()}
async function agInit(partidas){AG=partidas;const n=AG.find(p=>p.status!=='FINALIZADA');if(n)AD=new Date(n.data_hora.replace(' ','T'));
 CL=(await api('clubes/listar.php')).clubes;const o=CL.map(c=>`<option value="${c.id}">${esc(c.nome)}</option>`).join('');$('#ag-c').innerHTML=o;$('#ag-f').innerHTML=o;agDraw()}
function agAbrir(p){AE=p?p.id:null;$('#ag-dt').textContent=p?'Editar partida':'Nova partida';$('#ag-m').textContent='';
 $('#ag-r').value=p?p.rodada:1;$('#ag-c').value=p?p.clube_casa_id:C.clube_id;$('#ag-f').value=p?p.clube_fora_id:(CL.find(c=>c.id!==C.clube_id)||{}).id;
 $('#ag-d').value=p?p.data_hora.slice(0,16).replace(' ','T'):ymd(AD)+'T16:00';$('#ag-loc').value=p?(p.local_partida||''):'';adlg.showModal()}
$('#ag-novo').onclick=()=>agAbrir(null);
$('#ag-v').onclick=e=>{if(e.target.dataset.v){AV=e.target.dataset.v;agDraw()}};
const agMove=d=>{AD.setDate(AD.getDate()+d*(AV==='semana'?7:1));agDraw()};
$('#ag-p').onclick=()=>agMove(-1);$('#ag-n').onclick=()=>agMove(1);$('#ag-h').onclick=()=>{AD=new Date();agDraw()};
$('#ag-l').onclick=async e=>{const t=e.target;
 if(t.dataset.e)return agAbrir(AG.find(p=>p.id==t.dataset.e));
 if(t.dataset.x&&confirm('Excluir esta partida?')){try{await api('agenda/excluir.php',{method:'DELETE',body:{id:+t.dataset.x}});await agLoad()}catch(x){alert(x.message)}}};
$('#ag-s').onclick=async()=>{const body={temporada_id:C.temporada_id,rodada:+$('#ag-r').value,clube_casa_id:+$('#ag-c').value,clube_fora_id:+$('#ag-f').value,data_hora:$('#ag-d').value,local_partida:$('#ag-loc').value};
 try{if(AE){body.id=AE;await api('agenda/atualizar.php',{method:'PUT',body})}else await api('agenda/criar.php',{method:'POST',body});
  AD=new Date(body.data_hora);adlg.close();await agLoad()}catch(x){$('#ag-m').textContent=x.message}};

/* ===== FASE 1: forma, carta, química ===== */
let FORMA={},NOTAS={};
const fmTxt={V:'Vitória',E:'Empate',D:'Derrota'};
function fmCalc(P){const f={};
 P.filter(p=>p.status==='FINALIZADA'&&p.gols_casa!=null&&p.gols_fora!=null).sort((a,b)=>a.rodada-b.rodada||a.data_hora.localeCompare(b.data_hora)).forEach(p=>{
  [[p.clube_casa_id,p.gols_casa,p.gols_fora],[p.clube_fora_id,p.gols_fora,p.gols_casa]].forEach(([id,g,s])=>{(f[id]=f[id]||[]).push(g>s?'V':g===s?'E':'D')})});
 for(const id in f)f[id]=f[id].slice(-5);return f}
const fmDots=id=>(FORMA[id]||[]).map(r=>`<i class="f${r}" title="${fmTxt[r]}"></i>`).join('');
function fmInit(partidas){FORMA=fmCalc(partidas);
 $('#fb').innerHTML=fmDots(C.clube_id)?`<span class="fm" style="margin:0">${fmDots(C.clube_id)}</span>`:'—';
 $$('[data-f]').forEach(e=>e.innerHTML=fmDots(+e.dataset.f));quim();
 api('jogadores/listar.php').then(d=>d.jogadores.forEach(x=>NOTAS[x.id]=x)).catch(()=>{})}

/* química do XI: entrosamento por clube de origem + posição certa − números repetidos */
function quim(){const el=$('#qm');if(!el||!F)return;
 const xi=F.slots.map(s=>({s,j:byId(LINE[s])})),cl={},ns={};
 xi.forEach(({j})=>{if(!j)return;cl[j.sigla_clube]=(cl[j.sigla_clube]||0)+1;const n=NUM[j.jogador_id];ns[n]=(ns[n]||0)+1});
 let t=0;xi.forEach(({s,j})=>{if(!j)return;t+=j.posicao!==tipo(s)?.2:.4+.2*Math.min(3,cl[j.sigla_clube]-1)});
 const ent=Math.round(t/F.slots.length*100),rep=Object.values(ns).reduce((a,v)=>a+(v>1?v-1:0),0),q=Math.max(0,ent-rep*10);
 el.textContent=q;el.style.color=q>=80?'var(--g2)':q>=50?'var(--y)':'var(--r)';
 el.parentElement.title=`Entrosamento ${ent}% · números repetidos: ${rep}`}
const _pitch=pitch;pitch=function(){_pitch();quim()};

/* carta do jogador (aparece no topo do diálogo) */
function carta(j){const N=NOTAS[j.jogador_id]||{},tier=j.forca>=85?'ouro':j.forca>=75?'prata':'bronze',
 st=[['ATA',N.nota_ataque],['PAS',N.nota_passe],['DEF',N.nota_defesa],['GOL',N.nota_goleiro]].filter(x=>x[1]>0);
 return `<div class="carta ${tier}"><div class="ct"><div><b class="cov">${j.forca}</b><small>${j.posicao}</small>${crest(j.sigla_clube||'',26)}</div><span id="cs">${shirt(KIT,NUM[j.jogador_id],78)}</span></div><div class="cnm">${esc(j.jogador)}</div><div class="st">${st.map(([k,v])=>`<span><b>${v}</b> ${k}</span>`).join('')}</div></div>`}
const _dlgBody=dlgBody;dlgBody=function(){_dlgBody();const j=byId(CUR);if(j)$('#dl').insertAdjacentHTML('afterbegin',carta(j))};
$('#dl').addEventListener('input',e=>{if(e.target.id==='dn'&&$('#cs'))$('#cs').innerHTML=shirt(KIT,NUM[CUR],78)});

async function novo(){$('#novo').classList.remove('hide');
 let T=null;try{T=(await api('carreira/trocar_clube.php')).troca}catch(e){}
 if(T)$('#novo').insertAdjacentHTML('afterbegin',`<div class="card" style="margin-bottom:14px"><h3>Você deixou o ${esc(T.clube)}</h3><p class="mut">A temporada ${T.ano} continua de onde você parou. Escolha o seu novo clube.</p></div>`);
 const d=await api('clubes/listar.php');
 $('#cb').innerHTML=d.clubes.filter(c=>!T||c.id!==T.clube_id).map(c=>`<button class="btn d" data-c="${c.id}" style="display:flex;align-items:center;gap:10px;text-align:left">${crest(c.sigla,30)}<span>${esc(c.nome)}</span></button>`).join('');
 $('#cb').onclick=async e=>{const b=e.target.closest('[data-c]');if(!b)return;try{await api(T?'carreira/trocar_clube.php':'carreira/criar.php',{method:'POST',body:{clube_id:+b.dataset.c,nome_save:$('#save').value}});location.reload()}catch(x){alert(x.message)}}}

(async()=>{await header();let c;try{c=(await api('carreira/atual.php')).carreira}catch(e){if(e.status===404)return novo();return $('#main-msg').textContent=e.message}
 window.C=c;SG=c.sigla||'';$('#jogo').classList.remove('hide');
 const [c1,c2]=cores(SG);$('#bn').style.setProperty('--c1',c1==='#ffffff'?'#475569':c1);$('#bn').style.setProperty('--c2',c2);
 $('#bcrest').innerHTML=crest(SG,64);$('#eqn').textContent=c.clube||c.equipe;$('#eq').textContent=c.nome_save+' · Temporada '+(c.numero||1);$('#sd').textContent=brl(c.saldo);
 KIT=ls(kitKey())||defKit(SG);NUM=ls(numKey())||{};kitLoad();
 const [e,f,cl]=await Promise.all([api('elenco/listar.php',{query:{equipe_id:c.equipe_id}}),api('escalacao/obter.php',{query:{equipe_id:c.equipe_id}}),api('clubes/listar.php')]);
 cl.clubes.forEach(x=>SIGLA[x.id]=x.sigla);
 ELENCO=e.jogadores;FORM=f.formacoes;$('#fm').innerHTML=FORM.map(x=>`<option value="${x.id}">${x.nome}</option>`).join('');
 if(f.escalacao){F=FORM.find(x=>x.id===f.escalacao.formacao_id)||FORM[0];f.escalacao.jogadores.forEach(j=>{LINE[j.posicao_campo]=j.jogador_id;if(+j.numero_camisa>0)NUM[j.jogador_id]=+j.numero_camisa})}else F=FORM[0];
 ensureNums();$('#fm').value=F.id;autoFill();refreshAll();
 const r=await api('ranking.php',{query:{temporada_id:c.temporada_id}});
 $('#cl').innerHTML=r.ranking.slice(0,8).map(t=>`<tr class="${t.clube_id===c.clube_id?'me':''}"><td>${t.posicao}</td><td><span class="cell">${crest(t.sigla||'',20)}${esc(t.clube)}<span class="fm" data-f="${t.clube_id}"></span></span></td><td class="n hl">${t.pontos}</td><td class="n">${t.saldo_gols}</td></tr>`).join('');
 const a=await api('agenda/listar.php',{query:{temporada_id:c.temporada_id}});
  agInit(a.partidas);
 fmInit(a.partidas);
 const n=a.partidas.find(p=>p.status!=='FINALIZADA'&&(p.clube_casa_id===c.clube_id||p.clube_fora_id===c.clube_id));
 $('#rd').innerHTML=n?`<div class="row sp" style="margin-bottom:8px"><span class="cell">${crest(SIGLA[n.clube_casa_id]||'',34)}<b>${esc(n.clube_casa)}</b></span><span class="mut">x</span><span class="cell"><b>${esc(n.clube_fora)}</b>${crest(SIGLA[n.clube_fora_id]||'',34)}</span></div>Rodada ${n.rodada} · ${esc(n.data_hora)}`:`<div class="row sp"><b>Temporada ${c.ano} encerrada</b><button class="btn y" id="nt">Iniciar temporada ${c.ano+1}</button></div>`;
 const bt=$('#nt');if(bt)bt.onclick=async()=>{if(!confirm('Encerrar a temporada ${c.ano}? As partidas que faltarem serão simuladas.'))return;bt.disabled=true;try{await api('carreira/nova_temporada.php',{method:'POST',body:{}});location.reload()}catch(x){alert(x.message);bt.disabled=false}}})();
</script>
<?php rodape();