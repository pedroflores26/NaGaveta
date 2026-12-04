<?php
// Posições do campo para uma formação (linha do banco `formacoes`).
function slotsDaFormacao(array $f): array {
    $s = ['GOL'];
    $d = (int) $f['defensores'];
    if ($d === 4)      { $s = array_merge($s, ['ZAG1', 'ZAG2', 'LAT1', 'LAT2']); }
    elseif ($d === 5)  { $s = array_merge($s, ['ZAG1', 'ZAG2', 'ZAG3', 'LAT1', 'LAT2']); }
    else for ($i = 1; $i <= $d; $i++) $s[] = 'ZAG' . $i;
    for ($i = 1; $i <= (int) $f['meio_campistas']; $i++) $s[] = 'MEI' . $i;
    for ($i = 1; $i <= (int) $f['atacantes']; $i++) $s[] = 'ATA' . $i;
    return $s;
}
