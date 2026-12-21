<?php
// 10-mashq: saralash va maqolalar massivi
header('Content-Type: text/plain; charset=utf-8');

$sonlar = [42, 7, 19, 3, 25];
sort($sonlar);
echo 'sort: ', implode(' ', $sonlar), "\n";
rsort($sonlar);
echo 'rsort: ', implode(' ', $sonlar), "\n";

$soni = ['web' => 3, 'ai' => 2, 'design' => 4];
asort($soni);     // qiymat bo'yicha, kalit saqlanadi
print_r($soni);
ksort($soni);     // kalit bo'yicha
print_r($soni);
arsort($soni);    // qiymat bo'yicha, kamayish
echo array_key_first($soni), "\n";

// Maqolalar: ichma-ich massivlarni saralash
$maqolalar = [
    ['sarlavha' => 'HTML5', 'sana' => '2026-10-12',
        'reyting' => 4.6],
    ['sarlavha' => 'PHP', 'sana' => '2026-11-14',
        'reyting' => 4.4],
    ['sarlavha' => 'NLP', 'sana' => '2026-11-20',
        'reyting' => 4.7],
];
usort($maqolalar,
    fn($a, $b) => $b['sana'] <=> $a['sana']);
echo implode(', ',
    array_column($maqolalar, 'sarlavha')), "\n";
usort($maqolalar,
    fn($a, $b) => $b['reyting'] <=> $a['reyting']);
echo $maqolalar[0]['sarlavha'], "\n";
echo implode(', ', array_column($maqolalar,
    'reyting', 'sarlavha')), "\n";
print_r(array_column($maqolalar, 'reyting',
    'sarlavha'));

// Topshiriq: maqolalarni sarlavha bo'yicha alifbo tartibida saralash
usort($maqolalar,
    fn($a, $b) => $a['sarlavha'] <=> $b['sarlavha']);
echo "Sarlavha bo'yicha (A-Z): ",
    implode(', ', array_column($maqolalar, 'sarlavha')), "\n";