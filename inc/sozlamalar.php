<?php
// Portal sozlamalari va umumiy konstantalar

// 01 Vaqt mintaqasi (sana va vaqt funksiyalari uchun)
date_default_timezone_set('Asia/Tashkent');

// 02 Maqolani o'qish tezligi (so'z / daqiqa)
if (!defined('OQISH_TEZLIGI')) {
    define('OQISH_TEZLIGI', 200);
}

// 03 Portal ishga tushgan sana (YYYY-MM-DD)
if (!defined('BOSHLANGAN_SANA')) {
    define('BOSHLANGAN_SANA', '2026-09-01');
}

// 04 Sahifalash uchun standart qiymat (keyingi darslar uchun)
if (!defined('YANGILIK_BETDA')) {
    define('YANGILIK_BETDA', 3);
}