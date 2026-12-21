<?php
// Maqolalarga hisoblanadigan maydonlarni qo'shish (A11).
// malumotlar.php va sozlamalar.php dan keyin ulanadi.

foreach ($maqolalar as $i => $m) {
    $vaqt = (int) ceil($m['sozlar'] / OQISH_TEZLIGI);
    $kun = strtotime($m['sana']);

    $maqolalar[$i]['vaqt'] = $vaqt;
    $maqolalar[$i]['yorliq'] = match (true) {
        $vaqt <= 5 => 'tez oʻqiladi',
        $vaqt <= 8 => 'oʻrtacha',
        default => 'chuqur oʻqish',
    };

    // 2026-10-12 -> 12-oktabr
    $maqolalar[$i]['sanaMatn'] = date('j', $kun)
        . '-' . $oylar[(int) date('n', $kun)];

    // Muallif ismi bosh harflari (UTF-8 xavfsiz)
    $qismlar = explode(' ', trim($m['muallif']));
    $maqolalar[$i]['avatar'] =
        mb_substr($qismlar[0], 0, 1, 'UTF-8')
        . mb_substr($qismlar[1] ?? '', 0, 1, 'UTF-8');
}