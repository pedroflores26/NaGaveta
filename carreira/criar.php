<?php
require_once __DIR__ . '/../resposta.php';
exigirMetodo('POST');
$usuarioId = exigirLogin();
$d = lerEntrada();
$clubeId = filter_var($d['clube_id'] ?? null, FILTER_VALIDATE_INT);
$nomeSave = trim((string) ($d['nome_save'] ?? ''));
if (!$clubeId || $clubeId <= 0) erro('Escolha um clube.');
if ($nomeSave === '') $nomeSave = 'Minha carreira';
if (mb_strlen($nomeSave, 'UTF-8') > 100) erro('O nome do save deve ter no máximo 100 caracteres.');
require_once __DIR__ . '/../db.php';

try {
    $pdo->beginTransaction();

    $clubes = $pdo->query("SELECT id, nome FROM clubes ORDER BY id")->fetchAll();
    $ids = array_map(fn($c) => (int) $c['id'], $clubes);
    $meu = null;
    foreach ($clubes as $c) if ((int) $c['id'] === $clubeId) $meu = $c;
    if (!$meu) { $pdo->rollBack(); erro('Clube não encontrado.', 404); }
    if (count($ids) < 8 || count($ids) % 2 !== 0) {
        $pdo->rollBack(); erro('É necessário um número par de clubes (mínimo 8).', 409);
    }

    // Equipe, carreira e temporada 1
    $pdo->prepare("INSERT INTO equipes (usuario_id, clube_id, nome, modo, saldo) VALUES (?, ?, ?, 'CARREIRA', 20000.00)")
        ->execute([$usuarioId, $clubeId, $meu['nome']]);
    $equipeId = (int) $pdo->lastInsertId();
    $pdo->prepare("INSERT INTO carreiras (usuario_id, equipe_id, clube_id, nome_save) VALUES (?, ?, ?, ?)")
        ->execute([$usuarioId, $equipeId, $clubeId, $nomeSave]);
    $carreiraId = (int) $pdo->lastInsertId();
    $pdo->prepare("INSERT INTO temporadas (carreira_id, numero, ano, status) VALUES (?, 1, ?, 'EM_ANDAMENTO')")
        ->execute([$carreiraId, (int) date('Y')]);
    $temporadaId = (int) $pdo->lastInsertId();

    // Elenco inicial = jogadores do clube escolhido
    $pdo->prepare("INSERT INTO elenco (equipe_id, jogador_id, preco_compra)
                   SELECT ?, id, preco_base FROM jogadores WHERE clube_id = ? AND ativo = 1")
        ->execute([$equipeId, $clubeId]);

    // Calendário: turno e returno (método do círculo)
    $n = count($ids); $rod = [];
    $lista = $ids;
    for ($r = 0; $r < $n - 1; $r++) {
        $jogos = [];
        for ($i = 0; $i < $n / 2; $i++) {
            $a = $lista[$i]; $b = $lista[$n - 1 - $i];
            $jogos[] = ($r % 2 === 0) ? [$a, $b] : [$b, $a];
        }
        $rod[] = $jogos;
        $ult = array_pop($lista);
        array_splice($lista, 1, 0, [$ult]);
    }
    $returno = array_map(fn($j) => array_map(fn($p) => [$p[1], $p[0]], $j), $rod);
    $todas = array_merge($rod, $returno);
    $nomes = array_column($clubes, 'nome', 'id');
    $inicio = new DateTime('next saturday 16:00');
    $ins = $pdo->prepare("INSERT INTO calendario (temporada_id, rodada, clube_casa_id, clube_fora_id, data_hora, local_partida, status)
                          VALUES (?, ?, ?, ?, ?, ?, 'AGENDADA')");
    $horas = ['16:00', '18:30', '21:00'];
    foreach ($todas as $k => $jogos) {
        $dia = (clone $inicio)->modify('+' . (7 * $k) . ' days')->format('Y-m-d');
        foreach ($jogos as $i => [$casa, $fora]) {
            $ins->execute([$temporadaId, $k + 1, $casa, $fora, $dia . ' ' . $horas[$i % 3] . ':00', 'Estádio do ' . $nomes[$casa]]);
        }
    }

    // Copa do Brasil: 8 clubes (o seu + 7 sorteados), quartas de final
    $outros = array_values(array_diff($ids, [$clubeId]));
    shuffle($outros);
    $copaClubes = array_merge([$clubeId], array_slice($outros, 0, 7));
    shuffle($copaClubes);
    $pdo->prepare("INSERT INTO copas (temporada_id, status) VALUES (?, 'EM_ANDAMENTO')")->execute([$temporadaId]);
    $copaId = (int) $pdo->lastInsertId();
    $pp = $pdo->prepare("INSERT INTO copa_participantes (copa_id, clube_id) VALUES (?, ?)");
    foreach ($copaClubes as $c) $pp->execute([$copaId, $c]);
    $cc = $pdo->prepare("INSERT INTO copa_confrontos (copa_id, fase, jogo, clube_casa_id, clube_fora_id) VALUES (?, 'QUARTAS', ?, ?, ?)");
    for ($j = 0; $j < 4; $j++) $cc->execute([$copaId, $j + 1, $copaClubes[$j * 2], $copaClubes[$j * 2 + 1]]);

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    throw $e;
}

responder([
    'sucesso' => true,
    'mensagem' => 'Carreira criada com sucesso!',
    'carreira' => ['id' => $carreiraId, 'equipe_id' => $equipeId, 'clube_id' => $clubeId, 'temporada_id' => $temporadaId, 'copa_id' => $copaId]
], 201);
