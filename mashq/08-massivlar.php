<?php
// 8-mashq: massiv yaratish, o'qish, o'zgartirish
header('Content-Type: text/plain; charset=utf-8');

// 01 Indeksli massiv: kalitlar 0, 1, 2 …
$tillar = ['HTML', 'CSS', 'JavaScript'];
echo $tillar[0], ' va ', $tillar[2], "\n";
$tillar[] = 'PHP';          // oxiriga qo'shish
$tillar[1] = 'CSS3';        // qiymatni almashtirish
echo count($tillar), " ta: ",
    implode(', ', $tillar), "\n";

// 02 Assotsiativ massiv: nomlangan kalitlar
$maqola = [
    'sarlavha' => 'HTML5 asoslari',
    'sozlar' => 1420,
    'reyting' => 4.6,
];
echo $maqola['sarlavha'], ' — ', $maqola['sozlar'],
    " so'z\n";
$maqola['muallif'] = 'Aziz Karimov';  // yangi kalit
unset($maqola['reyting']);            // o'chirish
print_r($maqola);

// 03 Kalit borligini tekshirish
var_dump(isset($maqola['muallif']));
var_dump(array_key_exists('reyting', $maqola));
echo $maqola['teg'] ?? 'teg yoʻq', "\n";

// 04 Ko'p o'lchovli massiv
$portal = [
    'web' => ['HTML', 'CSS', 'PHP'],
    'ai' => ['NLP', 'CV'],
];
echo $portal['web'][2], "\n";        // PHP
$portal['ai'][] = 'ML';
echo count($portal['ai']), "\n";      // 3
echo count($portal, COUNT_RECURSIVE), "\n";

// 05 range: sonlar ketma-ketligi
echo implode(' ', range(1, 10, 3)), "\n";

// Topshiriq: 'CSS3' ni unset bilan o'chirish va array_values farqi
unset($tillar[1]);
echo "--- unset(\$tillar[1]) dan keyin ---\n";
print_r($tillar);

$tillarTartibli = array_values($tillar);
echo "--- array_values dan keyin ---\n";
print_r($tillarTartibli);