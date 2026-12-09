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

 <div class="grid" style="grid-template-columns:1.2fr 1fr;margin-top:16px">
  <div class="card"><h3>Classificação</h3><table><thead><tr><th>#</th><th>Time</th><th class="n">Pts</th><th class="n">SG</th></tr></thead><tbody id="cl"></tbody></table><br><a class="btn y s" href="classificacao.php">Ver tabela</a></div>
  <div class="card"><h3>Próxima rodada</h3><div id="rd" class="mut" style="margin:10px 0">—</div><a class="btn" href="partidas.php">Ver partidas</a></div>
 </div>
</div>

<dialog id="dlg" style="background:var(--card);color:var(--tx);border:1px solid var(--bd);border-radius:12px;min-width:320px;max-width:380px;width:92%"><h3 id="dt"></h3><div id="dl"></div><br><button class="btn d s" onclick="dlg.close()">Fechar</button></dialog>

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

async function novo(){$('#novo').classList.remove('hide');const d=await api('clubes/listar.php');
 $('#cb').innerHTML=d.clubes.map(c=>`<button class="btn d" data-c="${c.id}" style="display:flex;align-items:center;gap:10px;text-align:left">${crest(c.sigla,30)}<span>${esc(c.nome)}</span></button>`).join('');
 $('#cb').onclick=async e=>{const b=e.target.closest('[data-c]');if(!b)return;try{await api('carreira/criar.php',{method:'POST',body:{clube_id:+b.dataset.c,nome_save:$('#save').value}});location.reload()}catch(x){alert(x.message)}}}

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
 $('#cl').innerHTML=r.ranking.slice(0,8).map(t=>`<tr class="${t.clube_id===c.clube_id?'me':''}"><td>${t.posicao}</td><td><span class="cell">${crest(t.sigla||'',20)}${esc(t.clube)}</span></td><td class="n hl">${t.pontos}</td><td class="n">${t.saldo_gols}</td></tr>`).join('');
 const a=await api('agenda/listar.php',{query:{temporada_id:c.temporada_id}});
 const n=a.partidas.find(p=>p.status!=='FINALIZADA'&&(p.clube_casa_id===c.clube_id||p.clube_fora_id===c.clube_id));
 $('#rd').innerHTML=n?`<div class="row sp" style="margin-bottom:8px"><span class="cell">${crest(SIGLA[n.clube_casa_id]||'',34)}<b>${esc(n.clube_casa)}</b></span><span class="mut">x</span><span class="cell"><b>${esc(n.clube_fora)}</b>${crest(SIGLA[n.clube_fora_id]||'',34)}</span></div>Rodada ${n.rodada} · ${esc(n.data_hora)}`:'Sem próxima partida.'})();
</script>
<?php rodape();