<?php require __DIR__.'/inc/layout.php'; topo('Mercado','mercado.php'); ?>
<div class="card"><div class="row"><h3 style="flex:1">Mercado de jogadores</h3>
 <input id="q" placeholder="Buscar..." style="width:200px"><select id="pos" style="width:120px"><option value="">Todas</option><option>GOL</option><option>ZAG</option><option>LAT</option><option>MEI</option><option>ATA</option></select></div>
<table><thead><tr><th>Nome</th><th>Pos.</th><th>Clube</th><th class="n">Força</th><th>Preço</th><th></th></tr></thead><tbody id="t"></tbody></table></div>
<script>
async function load(){const d=await api('jogadores/listar.php',{query:{busca:$('#q').value,posicao:$('#pos').value}});
 $('#t').innerHTML=d.jogadores.slice(0,100).map(j=>`<tr><td>${esc(j.nome)}</td><td>${j.posicao}</td><td><span class="cell">${crest(j.sigla_clube,20)}${esc(j.sigla_clube)}</span></td><td class="n hl">${j.forca}</td><td>${brl(j.preco_base)}</td><td><button class="btn s" data-id="${j.id}">Contratar</button></td></tr>`).join('')}
let tm;$('#q').oninput=()=>{clearTimeout(tm);tm=setTimeout(load,300)};$('#pos').onchange=load;
$('#t').onclick=async e=>{const id=e.target.dataset.id;if(!id)return;
 if(!window.EQUIPE)return alert('Crie uma carreira primeiro.');
 try{await api('elenco/contratar.php',{method:'POST',body:{equipe_id:EQUIPE.id,jogador_id:+id}});await header();alert('Jogador contratado!')}catch(x){alert(x.message)}};
header();load();
</script>
<?php rodape();
