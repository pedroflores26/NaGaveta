<?php require __DIR__.'/inc/layout.php'; topo('Diretoria','diretoria.php'); ?>
<h2>DIRETORIA</h2><p class="mut">Central de gestão do clube · dados de exemplo (o backend ainda não tem diretoria)</p>
<div class="tabs" id="tb"></div><div id="v"></div>
<script>
const T={
'Visão geral':`<div class="grid" style="grid-template-columns:repeat(4,1fr)"><div class="card"><span class="mut">Confiança</span><div class="big hl">87%</div></div><div class="card"><span class="mut">Objetivos</span><div class="big hl">2/4</div></div><div class="card"><span class="mut">Finanças</span><div class="big hl">R$ 100 mil</div></div><div class="card"><span class="mut">Mensagens</span><div class="big hl">3 novas</div></div></div><div class="card" style="margin-top:16px"><h3>Painel da diretoria</h3><p>Meta no Brasileirão: <b>Classificar para Libertadores</b></p><p>Meta na Copa do Brasil: <b>Chegar à semifinal</b></p></div>`,
'Objetivos':`<div class="card"><table><tr><th>Objetivo</th><th>Recompensa</th><th>Progresso</th></tr><tr><td>Terminar no G4</td><td>R$ 5 milhões</td><td>4º</td></tr><tr><td>Chegar à semifinal da Copa</td><td>R$ 3 milhões</td><td>Quartas</td></tr><tr><td>Vencer 5 partidas seguidas</td><td>R$ 1 milhão</td><td class="hl">5/5 ✓</td></tr><tr><td>Contratar 2 jogadores</td><td>R$ 500 mil</td><td class="hl">2/2 ✓</td></tr></table></div>`,
'Finanças':`<div class="card"><table><tr><th>Data</th><th>Descrição</th><th>Valor</th></tr><tr><td>01/12</td><td>Premiação · Copa do Brasil</td><td class="hl">+ R$ 800 mil</td></tr><tr><td>28/11</td><td>Salários do elenco</td><td style="color:var(--r)">− R$ 850 mil</td></tr><tr><td>20/11</td><td>Bônus da diretoria</td><td class="hl">+ R$ 1 milhão</td></tr></table></div>`,
'Mensagens':`<div class="card"><p><b>Estamos confiantes no seu trabalho. Continue assim!</b><br><span class="mut">Presidência do clube</span></p><p><b>A torcida espera uma classificação para a Libertadores.</b></p></div>`,
'Reuniões':`<div class="grid g2">${['Solicitar aumento no orçamento','Pedir verba para contratar jogadores','Negociar metas da temporada','Solicitar melhorias na estrutura'].map(t=>`<div class="card"><h3>${t}</h3><br><button class="btn y s">Solicitar reunião</button></div>`).join('')}</div>`};
const k=Object.keys(T);function show(n){$('#tb').innerHTML=k.map(x=>`<span class="tab${x===n?' on':''}" data-k="${x}">${x}</span>`).join('');$('#v').innerHTML=T[n]}
$('#tb').onclick=e=>e.target.dataset.k&&show(e.target.dataset.k);show(k[0]);header();
</script>
<?php rodape();
