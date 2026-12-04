<?php
require_once __DIR__ . '/../resposta.php';
require_once __DIR__ . '/../inc/sim.php';
exigirMetodo('GET');
$usuarioId = exigirLogin();
$temporadaId = filter_var($_GET['temporada_id'] ?? null, FILTER_VALIDATE_INT);
if (!$temporadaId || $temporadaId <= 0) erro('ID da temporada inválido.');
require_once __DIR__ . '/../db.php';
if (!carreiraDaTemporada($pdo, $temporadaId, $usuarioId)) erro('Temporada não encontrada.', 404);

$s = $pdo->prepare("SELECT id, status, campeao_id FROM copas WHERE temporada_id = ? LIMIT 1");
$s->execute([$temporadaId]);
$copa = $s->fetch();
if (!$copa) erro('Copa não encontrada.', 404);

$s = $pdo->prepare("
    SELECT cc.id, cc.fase, cc.jogo, cc.gols_casa, cc.gols_fora, cc.penaltis_casa, cc.penaltis_fora, cc.vencedor_id, cc.status,
           casa.id AS clube_casa_id, casa.nome AS clube_casa, casa.sigla AS sigla_casa,
           fora.id AS clube_fora_id, fora.nome AS clube_fora, fora.sigla AS sigla_fora
    FROM copa_confrontos cc
    INNER JOIN clubes casa ON casa.id = cc.clube_casa_id
    INNER JOIN clubes fora ON fora.id = cc.clube_fora_id
    WHERE cc.copa_id = ?
    ORDER BY FIELD(cc.fase, 'QUARTAS', 'SEMIFINAL', 'FINAL'), cc.jogo
");
$s->execute([$copa['id']]);
$conf = $s->fetchAll();
foreach ($conf as &$c) {
    foreach (['id','jogo','gols_casa','gols_fora','penaltis_casa','penaltis_fora','vencedor_id','clube_casa_id','clube_fora_id'] as $k) {
        if ($c[$k] !== null) $c[$k] = (int) $c[$k];
    }
}
unset($c);
responder(['sucesso' => true, 'copa' => ['id' => (int) $copa['id'], 'status' => $copa['status'], 'campeao_id' => $copa['campeao_id'] !== null ? (int) $copa['campeao_id'] : null], 'confrontos' => $conf]);
