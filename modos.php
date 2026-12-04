<?php require __DIR__.'/inc/layout.php'; topo('Modo de jogo'); ?>
<h2 style="text-align:center;margin:20px 0 30px">ESCOLHA UM MODO DE JOGO</h2>
<div class="grid g2" style="max-width:800px;margin:auto">
 <div class="mode"><div style="font-size:60px">⚽</div><h3>Modo Online</h3><p class="mut">Monte o seu elenco, gerencie o seu time e dispute partidas contra outros jogadores.</p><button class="btn" id="on">Acessar</button></div>
 <div class="mode"><div style="font-size:60px">🏆</div><h3>Modo Carreira</h3><p class="mut">Assuma um clube, dispute o Brasileirão e a Copa do Brasil.</p><a class="btn" href="carreira.php" style="display:inline-block">Acessar</a></div>
</div>
<p class="msg" id="mm" style="text-align:center"></p>
<script>header();$('#on').onclick=()=>$('#mm').textContent='O modo online ainda não possui endpoints no backend.'</script>
<?php rodape();
