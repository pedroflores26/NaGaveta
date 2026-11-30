
<?php

/**
 * Bloqueia os clubes durante a operação e verifica
 * se algum deles já possui partida no mesmo horário.
 *
 * Deve ser chamado dentro de uma transação.
 */
function bloquearEVerificarConflito(
    PDO $pdo,
    int $clubeCasa,
    int $clubeFora,
    string $dataHora,
    ?int $ignorarPartidaId = null
): void {

    if ($clubeCasa <= 0 || $clubeFora <= 0 || $clubeCasa === $clubeFora) {
        erro('Os clubes informados são inválidos.', 400);
    }

    // Bloqueia os clubes sempre em ordem crescente,
    // reduzindo a possibilidade de deadlocks.
    $clubes = [$clubeCasa, $clubeFora];
    sort($clubes);

    $stmt = $pdo->prepare("
        SELECT id
        FROM clubes
        WHERE id IN (?, ?)
        ORDER BY id
        FOR UPDATE
    ");

    $stmt->execute($clubes);

    if ($stmt->rowCount() !== 2) {
        erro('Um ou mais clubes não foram encontrados.', 404);
    }

    // Procura partidas que envolvam qualquer um dos clubes
    // no mesmo horário.
    $sql = "
        SELECT id
        FROM calendario
        WHERE data_hora = ?
          AND (
              clube_casa_id IN (?, ?)
              OR clube_fora_id IN (?, ?)
          )
    ";

    $parametros = [
        $dataHora,
        $clubeCasa,
        $clubeFora,
        $clubeCasa,
        $clubeFora
    ];

    if ($ignorarPartidaId !== null) {
        $sql .= " AND id <> ?";
        $parametros[] = $ignorarPartidaId;
    }

    $sql .= " LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parametros);

    if ($stmt->fetch()) {
        erro(
            'Um dos clubes já possui uma partida marcada nesse horário.',
            409
        );
    }
}
