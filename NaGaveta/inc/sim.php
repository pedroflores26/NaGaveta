<?php
// Funções compartilhadas de simulação (agenda e copa).
function golsPoisson(float $lambda): int {
    $L = exp(-$lambda); $k = 0; $p = 1.0;
    do { $k++; $p *= mt_rand() / mt_getrandmax(); } while ($p > $L);
    return $k - 1;
}

// Força do clube = média dos 11 melhores (time incompleto é penalizado).
function forcaClube(PDO $pdo, int $clubeId, int $carreiraClubeId, int $equipeId): float {
    if ($clubeId === $carreiraClubeId) {
        $s = $pdo->prepare("SELECT j.forca FROM escalacao_jogadores ej
            INNER JOIN escalacoes e ON e.id = ej.escalacao_id
            INNER JOIN jogadores j ON j.id = ej.jogador_id
            WHERE e.equipe_id = ? AND e.modo = 'CARREIRA' AND e.rodada_id IS NULL");
        $s->execute([$equipeId]);
        $v = array_map('intval', $s->fetchAll(PDO::FETCH_COLUMN));
        if (count($v) === 0) {
            $s = $pdo->prepare("SELECT j.forca FROM elenco el INNER JOIN jogadores j ON j.id = el.jogador_id
                WHERE el.equipe_id = ? AND el.ativo = 1 ORDER BY j.forca DESC LIMIT 11");
            $s->execute([$equipeId]);
            $v = array_map('intval', $s->fetchAll(PDO::FETCH_COLUMN));
        }
        return array_sum($v) / 11;
    }
    $s = $pdo->prepare("SELECT forca FROM jogadores WHERE clube_id = ? AND ativo = 1 ORDER BY forca DESC LIMIT 11");
    $s->execute([$clubeId]);
    $v = array_map('intval', $s->fetchAll(PDO::FETCH_COLUMN));
    return $v ? array_sum($v) / 11 : 70.0;
}

function placar(float $fCasa, float $fFora): array {
    $lc = max(0.3, min(3.5, 1.35 * 1.1 * pow($fCasa / max($fFora, 1), 3)));
    $lf = max(0.3, min(3.5, 1.35 * pow($fFora / max($fCasa, 1), 3)));
    return [golsPoisson($lc), golsPoisson($lf)];
}

function penaltis(): array {
    do {
        $a = 0; $b = 0;
        for ($i = 0; $i < 5; $i++) {
            $a += (mt_rand(1, 100) <= 76) ? 1 : 0;
            $b += (mt_rand(1, 100) <= 76) ? 1 : 0;
        }
    } while ($a === $b);
    return [$a, $b];
}

// Dados da carreira dona da temporada (ou null se não for do usuário).
function carreiraDaTemporada(PDO $pdo, int $temporadaId, int $usuarioId): ?array {
    $s = $pdo->prepare("SELECT c.id, c.clube_id, c.equipe_id FROM temporadas t
        INNER JOIN carreiras c ON c.id = t.carreira_id WHERE t.id = ? AND c.usuario_id = ?");
    $s->execute([$temporadaId, $usuarioId]);
    return $s->fetch() ?: null;
}
