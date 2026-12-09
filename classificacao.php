<?php require __DIR__.'/inc/layout.php'; topo('Classificação','classificacao.php'); ?>
<div class="card"><h2>Brasileirão</h2><p class="mut" id="sub"></p>
<table><thead><tr><th>Pos</th><th>Time</th><th class="n">Pts</th><th class="n">J</th><th class="n">V</th><th class="n">E</th><th class="n">D</th><th class="n">GP</th><th class="n">GC</th><th class="n">SG</th></tr></thead><tbody id="t"></tbody></table></div>
<script>(async()=>{await header();const c=await carreira();if(!c||!c.temporada_id)return;
 const r=await api('ranking.php',{query:{temporada_id:c.temporada_id}});$('#sub').textContent=`Temporada ${r.temporada.numero} · ${r.temporada.ano}`;
 $('#t').innerHTML=r.ranking.map(t=>`<tr${t.clube_id===c.clube_id?' style="background:#16301a"':''}><td>${t.posicao}</td><td><span class="cell">${crest(t.sigla,22)}${esc(t.clube)}</span></td><td class="n hl">${t.pontos}</td><td class="n">${t.jogos}</td><td class="n">${t.vitorias}</td><td class="n">${t.empates}</td><td class="n">${t.derrotas}</td><td class="n">${t.gols_pro}</td><td class="n">${t.gols_contra}</td><td class="n">${t.saldo_gols}</td></tr>`).join('')})()</script>
<?php rodape();
