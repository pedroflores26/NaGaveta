<?php require __DIR__.'/inc/layout.php'; topo('Carreira','carreira.php'); ?>
<div id="novo" class="card hide"><h3>Nova carreira</h3><p class="mut">Escolha o clube que você vai comandar.</p>
 <label>Nome do save</label><input id="save" value="Minha carreira" maxlength="100" style="max-width:300px">
 <div class="grid" style="grid-template-columns:repeat(auto-fill,minmax(150px,1fr));margin-top:14px" id="cb"></div></div>
<div id="jogo" class="hide">
<div class="grid g3">
 <div class="card"><div class="row sp"><div><h3>Minha Equipe</h3><span class="mut" id="eq"></span></div><select id="fm" style="width:120px"></select></div>
  <div class="pitch" id="pitch" style="margin-top:10px"></div><p class="mut" style="font-size:12px">Clique em uma posição para trocar o jogador.</p></div>
 <div class="card"><div class="row sp"><div><h3>Elenco</h3><span class="mut">Gerencie os jogadores do seu time</span></div><input id="q" placeholder="Buscar jogador..." style="width:200px"></div>
  <table><thead><tr><th>Nome</th><th>Posição</th><th>Clube</th><th class="n">Força</th><th></th></tr></thead><tbody id="el"></tbody></table></div>
</div>
<div class="row" style="justify-content:flex-end;margin:12px 0"><span class="msg" id="sm" style="color:var(--g2)"></span><button class="btn o" id="rs">Resetar time</button><button class="btn y" id="sv">Salvar escalação</button></div>
<div class="grid" style="grid-template-columns:1fr 1.2fr 1fr">
 <div class="card"><span class="mut">Seu saldo</span><div class="big hl" id="sd">—</div></div>
 <div class="card"><h3>Classificação</h3><table><thead><tr><th>#</th><th>Time</th><th class="n">Pts</th><th class="n">SG</th></tr></thead><tbody id="cl"></tbody></table><a class="btn y s" href="classificacao.php">Ver tabela</a></div>
 <div class="card"><h3>Rodada</h3><div id="rd" class="mut">—</div><br><a class="btn" href="partidas.php">Ver partidas</a></div>
</div></div>
<dialog id="dlg" style="background:var(--card);color:var(--tx);border:1px solid var(--bd);border-radius:12px;min-width:300px"><h3 id="dt"></h3><div id="dl"></div><br><button class="btn d s" onclick="dlg.close()">Fechar</button></dialog>
<script>
let ELENCO=[],FORM=[],F=null,LINE={},SLOT=null;
const tipo=s=>s.replace(/\d+/g,'');
function coords(sl){const o={},row=(a,y)=>a.forEach((s,i)=>o[s]=[(i+1)/(a.length+1)*100,y]),of=t=>sl.filter(s=>tipo(s)===t);
 row(of('GOL'),90);const lat=of('LAT'),zag=of('ZAG');row(lat.length?[lat[0],...zag,lat[1]].filter(Boolean):zag,72);
 const m=of('MEI');if(m.length>4){row(m.slice(0,2),58);row(m.slice(2),38)}else row(m,48);row(of('ATA'),16);return o}
function autoFill(force){if(force)LINE={};const ids=new Set(ELENCO.map(j=>j.jogador_id));
 for(const s in LINE)if(!ids.has(LINE[s]))delete LINE[s];
 const used=new Set(Object.values(LINE));
 for(const s of F.slots){if(LINE[s])continue;const j=ELENCO.filter(j=>j.posicao===tipo(s)&&!used.has(j.jogador_id)).sort((a,b)=>b.forca-a.forca)[0];if(j){LINE[s]=j.jogador_id;used.add(j.jogador_id)}}}
function pitch(){const c=coords(F.slots);$('#pitch').innerHTML=F.slots.map(s=>{const j=ELENCO.find(x=>x.jogador_id===LINE[s]);const [x,y]=c[s];
 return `<div class="pl" data-s="${s}" style="left:${x}%;top:${y}%;cursor:pointer"><i>${j?j.forca:'+'}</i>${j?esc(j.jogador.split(' ').slice(-1)[0]):tipo(s)}</div>`}).join('')}
function tabela(){const q=$('#q').value.toLowerCase();
 $('#el').innerHTML=ELENCO.filter(j=>j.jogador.toLowerCase().includes(q)).map(j=>`<tr><td>${esc(j.jogador)}</td><td>${j.posicao}</td><td>${esc(j.sigla_clube||'')}</td><td class="n hl">${j.forca}</td><td><button class="btn d s" data-id="${j.jogador_id}">Remover</button></td></tr>`).join('')||'<tr><td colspan=5 class="mut">Elenco vazio. Contrate no Mercado.</td></tr>'}
$('#pitch').onclick=e=>{const el=e.target.closest('.pl');if(!el)return;SLOT=el.dataset.s;$('#dt').textContent='Escolher '+tipo(SLOT);
 $('#dl').innerHTML=ELENCO.filter(j=>j.posicao===tipo(SLOT)).map(j=>`<p><button class="btn d s" style="width:100%" data-j="${j.jogador_id}">${esc(j.jogador)} · ${j.forca}</button></p>`).join('')||'<p class="mut">Nenhum jogador nessa posição.</p>';dlg.showModal()};
$('#dl').onclick=e=>{const id=+e.target.dataset.j;if(!id)return;const o=Object.keys(LINE).find(k=>LINE[k]===id);if(o)LINE[o]=LINE[SLOT];LINE[SLOT]=id;if(o&&!LINE[o])delete LINE[o];dlg.close();pitch()};
$('#fm').onchange=()=>{F=FORM.find(f=>f.id==$('#fm').value);autoFill(true);pitch()};
$('#rs').onclick=()=>{autoFill(true);pitch()};
$('#sv').onclick=async()=>{const js=F.slots.map(s=>({posicao_campo:s,jogador_id:LINE[s]}));if(js.some(j=>!j.jogador_id))return alert('Preencha todas as posições antes de salvar.');
 try{await api('escalacao/salvar.php',{method:'POST',body:{equipe_id:C.equipe_id,formacao_id:F.id,jogadores:js}});$('#sm').textContent='Escalação salva!';setTimeout(()=>$('#sm').textContent='',2500)}catch(x){alert(x.message)}};
$('#q').oninput=tabela;
$('#el').onclick=async e=>{const id=e.target.dataset.id;if(!id||!confirm('Remover jogador do elenco?'))return;
 try{await api('elenco/dispensar.php',{method:'POST',body:{equipe_id:C.equipe_id,jogador_id:+id}});ELENCO=ELENCO.filter(j=>j.jogador_id!=id);autoFill();pitch();tabela();await header()}catch(x){alert(x.message)}};
async function novo(){$('#novo').classList.remove('hide');const d=await api('clubes/listar.php');
 $('#cb').innerHTML=d.clubes.map(c=>`<button class="btn d" data-c="${c.id}">${esc(c.nome)}</button>`).join('');
 $('#cb').onclick=async e=>{const id=+e.target.dataset.c;if(!id)return;try{await api('carreira/criar.php',{method:'POST',body:{clube_id:id,nome_save:$('#save').value}});location.reload()}catch(x){alert(x.message)}}}
(async()=>{await header();let c;try{c=(await api('carreira/atual.php')).carreira}catch(e){if(e.status===404)return novo();return $('#main-msg').textContent=e.message}
 window.C=c;$('#jogo').classList.remove('hide');$('#eq').textContent=c.equipe+' · '+c.nome_save;$('#sd').textContent=brl(c.saldo);
 const [e,f]=await Promise.all([api('elenco/listar.php',{query:{equipe_id:c.equipe_id}}),api('escalacao/obter.php',{query:{equipe_id:c.equipe_id}})]);
 ELENCO=e.jogadores;FORM=f.formacoes;$('#fm').innerHTML=FORM.map(x=>`<option value="${x.id}">${x.nome}</option>`).join('');
 if(f.escalacao){F=FORM.find(x=>x.id===f.escalacao.formacao_id)||FORM[0];f.escalacao.jogadores.forEach(j=>LINE[j.posicao_campo]=j.jogador_id)}else F=FORM[0];
 $('#fm').value=F.id;autoFill();pitch();tabela();
 const r=await api('ranking.php',{query:{temporada_id:c.temporada_id}});
 $('#cl').innerHTML=r.ranking.slice(0,6).map(t=>`<tr><td>${t.posicao}</td><td>${esc(t.sigla||t.clube)}</td><td class="n hl">${t.pontos}</td><td class="n">${t.saldo_gols}</td></tr>`).join('');
 const a=await api('agenda/listar.php',{query:{temporada_id:c.temporada_id}});
 const n=a.partidas.find(p=>p.status!=='FINALIZADA'&&(p.clube_casa_id===c.clube_id||p.clube_fora_id===c.clube_id));
 $('#rd').innerHTML=n?`<b>${esc(n.clube_casa)}</b> x <b>${esc(n.clube_fora)}</b><br>Rodada ${n.rodada} · ${esc(n.data_hora)}`:'Sem próxima partida.'})();
</script>
<?php rodape();
