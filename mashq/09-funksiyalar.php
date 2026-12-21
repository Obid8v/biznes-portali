<?php
// 9-mashq: massiv funksiyalari
header('Content-Type: text/plain; charset=utf-8');

$baholar = [5, 3, 4, 5, 2, 4, 5];

// 01 Hisob
echo 'Soni: ', count($baholar), "\n";
echo 'Yigʻindi: ', array_sum($baholar), "\n";
echo 'Eng katta: ', max($baholar), "\n";
echo 'Oʻrtacha: ', round(array_sum($baholar)
    / count($baholar), 2), "\n";

// 02 Qidirish
var_dump(in_array(2, $baholar));
echo 'Birinchi 4 indeksi: ',
    array_search(4, $baholar), "\n";
print_r(array_count_values($baholar));

// 03 Qism olish va birlashtirish
echo implode(' ', array_slice($baholar, 1, 3)), "\n";
$a = ['HTML', 'CSS'];
$b = ['PHP', 'MySQL'];
echo implode(', ', array_merge($a, $b)), "\n";
echo implode(' ', array_unique($baholar)), "\n";

// 04 Satr <-> massiv
$teglar = explode(',', 'html,css,php');
print_r($teglar);
echo implode(' | ', $teglar), "\n";

// 05 Filtrlash va o'zgartirish
$alo = array_filter($baholar, fn($b) => $b === 5);
echo 'Aʼlo: ', count($alo), " ta\n";
print_r($alo);
print_r(array_values($alo));
$foiz = array_map(fn($b) => $b * 20, $baholar);
echo implode(' ', $foiz), "\n";

// 06 Kalitlar va qiymatlar
$soni = ['web' => 3, 'ai' => 2, 'design' => 2];
echo implode(', ', array_keys($soni)), "\n";
echo array_sum(array_values($soni)), "\n";

// Topshiriq 1: 3 dan past baholar
$pastBaholar = array_filter($baholar, fn($b) => $b < 3);
echo "3 dan past baholar:\n";
print_r(array_values($pastBaholar));

// Topshiriq 2: +1 ball (5 dan oshirmay)
$yangiBaholar = array_map(fn($b) => min(5, $b + 1), $baholar);
echo "Yangi baholar:\n";
print_r($yangiBaholar);