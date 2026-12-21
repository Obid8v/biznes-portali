<?php
// Portal ma'lumotlari: massivlar (A11)

// 01 Kategoriyalar: kalit => nom
$kategoriyalar = [
    'web' => 'Web dasturlash',
    'ai' => 'Sunʼiy intellekt',
    'design' => 'Dizayn',
    'career' => 'Karyera',
    'tools' => 'Vositalar',
];

// 02 Maqolalar: assotsiativ massivlar ro'yxati
$maqolalar = [
    [
        'id' => 1,
        'sarlavha' => 'HTML5: teglar ortidagi maʼno',
        'tavsif' => 'Sahifa tuzilmasini semantik teglar bilan toʻgʻri tashkil etishni oʻrganamiz.',
        'kategoriya' => ['web', 'tools'],
        'teg' => 'HTML5',
        'muallif' => 'Aziz Karimov',
        'sana' => '2026-10-12',
        'sozlar' => 1420,
        'reyting' => 4.6,
        'muqova' => 'cover-html.svg',
    ],
    [
        'id' => 2,
        'sarlavha' => 'CSS Grid va tartib asoslari',
        'tavsif' => 'Zamonaviy sahifa toʻrlarini moslashuvchan qurish usullari.',
        'kategoriya' => ['web', 'design'],
        'teg' => 'CSS',
        'muallif' => 'Madina Sobirova',
        'sana' => '2026-10-18',
        'sozlar' => 1180,
        'reyting' => 4.3,
        'muqova' => 'cover-html.svg',
    ],
    [
        'id' => 3,
        'sarlavha' => 'PHP: server tomonidagi birinchi qadam',
        'tavsif' => 'Oʻzgaruvchilar, turlar va amallar portal misolida.',
        'kategoriya' => ['web'],
        'teg' => 'PHP',
        'muallif' => 'Aziz Karimov',
        'sana' => '2026-11-14',
        'sozlar' => 1540,
        'reyting' => 4.5,
        'muqova' => 'cover-html.svg',
    ],
    [
        'id' => 4,
        'sarlavha' => 'Matnni tasniflash: ilk model',
        'tavsif' => 'Oʻzbekcha matnlarni toifalarga ajratuvchi oddiy model.',
        'kategoriya' => ['ai'],
        'teg' => 'NLP',
        'muallif' => 'Dilnoza Rahimova',
        'sana' => '2026-11-20',
        'sozlar' => 1690,
        'reyting' => 4.7,
        'muqova' => 'cover-ai.svg',
    ],
    [
        'id' => 5,
        'sarlavha' => 'Neyron tarmoq qanday oʻrganadi?',
        'tavsif' => 'Ogʻirliklar, yoʻqotish funksiyasi va gradient tushish.',
        'kategoriya' => ['ai', 'tools'],
        'teg' => 'AI',
        'muallif' => 'Dilnoza Rahimova',
        'sana' => '2026-10-28',
        'sozlar' => 1760,
        'reyting' => 4.8,
        'muqova' => 'cover-ai.svg',
    ],
    [
        'id' => 6,
        'sarlavha' => 'Rang va kontrast: oʻqiladigan dizayn',
        'tavsif' => 'WCAG kontrast talablari va ranglar palitrasini tanlash.',
        'kategoriya' => ['design'],
        'teg' => 'UI/UX',
        'muallif' => 'Madina Sobirova',
        'sana' => '2026-11-07',
        'sozlar' => 1240,
        'reyting' => 4.4,
        'muqova' => 'cover-career.svg',
    ],
    [
        'id' => 7,
        'sarlavha' => 'Figmaʼdan kodgacha: birinchi maket',
        'tavsif' => 'Komponentlarni loyihadan interfeysga koʻchirish tartibi.',
        'kategoriya' => ['design', 'tools'],
        'teg' => 'Figma',
        'muallif' => 'Sardor Aliyev',
        'sana' => '2026-10-05',
        'sozlar' => 1800,
        'reyting' => 3.4,
        'muqova' => 'cover-career.svg',
    ],
    [
        'id' => 8,
        'sarlavha' => 'Junior dasturchi portfeli',
        'tavsif' => 'GitHub loyihalari va rezyumeni toʻgʻri tayyorlash.',
        'kategoriya' => ['career', 'tools'],
        'teg' => 'Karyera',
        'muallif' => 'Sardor Aliyev',
        'sana' => '2026-10-22',
        'sozlar' => 1120,
        'reyting' => 4.1,
        'muqova' => 'cover-career.svg',
    ],
    [
        'id' => 9,
        'sarlavha' => 'JSON va API bilan ishlash',
        'tavsif' => 'Maʼlumot almashish formatlari va xatolarni boshqarish.',
        'kategoriya' => ['tools'],
        'teg' => 'JSON',
        'muallif' => 'Nodira Qodirova',
        'sana' => '2026-10-30',
        'sozlar' => 1100,
        'reyting' => 4.0,
        'muqova' => 'cover-html.svg',
    ],
    // O'zingiz qo'shgan 10-maqola (iqtisodiyot va biznes yo'nalishida)
    [
        'id' => 10,
        'sarlavha' => 'Kichik biznesda birlik iqtisodiyoti (Unit Economics)',
        'tavsif' => 'CAC, LTV va marjinal foydani hisoblash orqali biznes barqarorligini baholash.',
        'kategoriya' => ['career', 'tools'],
        'teg' => 'Biznes',
        'muallif' => 'Obidov Islombek',
        'sana' => '2026-12-18',
        'sozlar' => 1350,
        'reyting' => 4.9,
        'muqova' => 'cover-career.svg',
    ],
];

// 03 Yangiliklar (7 ta)
$yangiliklar = [
    ['sarlavha' => 'Markaziy bank sharhi eʼlon qilindi', 'tag' => 'Moliya', 'vaqt' => 3],
    ['sarlavha' => 'Fintex startaplar uchun grant dasturi', 'tag' => 'Startap', 'vaqt' => 4],
    ['sarlavha' => 'Eksport hajmi chorak yakunida oshdi', 'tag' => 'Savdo', 'vaqt' => 5],
    ['sarlavha' => 'Raqamli toʻlovlarda yangi standart', 'tag' => 'Texno', 'vaqt' => 3],
    ['sarlavha' => 'Kichik korxonalar uchun soliq eslatmasi', 'tag' => 'Huquq', 'vaqt' => 6],
    ['sarlavha' => 'Investitsiya forumi sanalari aniqlandi', 'tag' => 'Bozor', 'vaqt' => 4],
    ['sarlavha' => 'Maʼlumotlar tahlili boʻyicha ochiq dars', 'tag' => 'Taʼlim', 'vaqt' => 2],
];

// 04 IT wiki: atama => izoh
$wiki = [
    'API' => 'Application Programming Interface — dasturlar oʻrtasida maʼlumot almashish interfeysi.',
    'DOM' => 'Document Object Model — brauzerdagi HTML hujjatining obyektlar modeli.',
    'CRUD' => 'Create, Read, Update, Delete — maʼlumotni yaratish, oʻqish, yangilash va oʻchirish.',
];

$wikiYana = [
    'HTTP' => 'HyperText Transfer Protocol — brauzer va server oʻrtasidagi soʻrov-javob qoidalari.',
    'JSON' => 'JavaScript Object Notation — maʼlumot almashish uchun matnli format.',
    'AJAX' => 'Sahifani qayta yuklamasdan serverdan maʼlumot olish usuli.',
];

// 05 Sana nomlari: indeks 1 dan boshlanadi
$oylar = [
    1 => 'yanvar', 'fevral', 'mart', 'aprel',
    'may', 'iyun', 'iyul', 'avgust', 'sentabr',
    'oktabr', 'noyabr', 'dekabr',
];

$haftaKunlari = [
    1 => 'dushanba', 'seshanba', 'chorshanba',
    'payshanba', 'juma', 'shanba', 'yakshanba',
];