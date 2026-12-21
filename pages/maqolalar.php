<?php
// Barcha maqolalar sahifasi (A11)
require_once __DIR__ . '/../inc/sozlamalar.php';
require_once __DIR__ . '/../inc/malumotlar.php';
require_once __DIR__ . '/../inc/tayyorlash.php';

$asos = '../';
$faol = 'maqolalar';

// 01 Yangilari birinchi: sana bo'yicha saralash
usort($maqolalar, fn($a, $b) => $b['sana'] <=> $a['sana']);

// 02 Har bir kategoriyadagi maqolalar soni
$soni = [];
foreach ($kategoriyalar as $kalit => $nom) {
    $mos = array_filter($maqolalar, fn($m) => in_array($kalit, $m['kategoriya'], true));
    $soni[$kalit] = count($mos);
}

// 03 Teglar: takrorlanmaydigan, alifbo tartibida
$teglar = array_unique(array_column($maqolalar, 'teg'));
sort($teglar);

// 04 Eng yuqori baholangan 3 ta maqola
$reytingBoyicha = $maqolalar;
usort($reytingBoyicha, fn($a, $b) => $b['reyting'] <=> $a['reyting']);
$eng = array_slice($reytingBoyicha, 0, 3);

// 05 Mualliflar: kim nechta maqola yozgan
$mualliflar = array_count_values(array_column($maqolalar, 'muallif'));
arsort($mualliflar);
$faolMuallif = array_key_first($mualliflar);
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Maqolalar — Iqtisodiyot va Biznes Portali</title>
  <link rel="icon" type="image/x-icon" href="../favicon.ico">
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../main.css">
  <link rel="stylesheet" href="../lesson5.css">
  <link rel="stylesheet" href="../lesson6.css">
  <script src="../script.js" defer></script>
</head>
<body>
  <header class="sayt-header">
    <div class="header-chap">
      <h1>Maqolalar</h1>
      <nav>
        <ul>
          <li><a href="../index.php">Bosh sahifa</a></li>
          <li><a href="maqolalar.php" class="joriy">Maqolalar</a></li>
          <li><a href="../register.html">Ro‘yxatdan o‘tish</a></li>
          <li><a href="../user.html">Foydalanuvchi</a></li>
        </ul>
      </nav>
    </div>
    <button id="rejim-tugmasi" type="button" aria-pressed="false">Tungi ko‘rinish</button>
  </header>

  <main id="asosiy">
    <section class="page-intro" aria-labelledby="sahifa-title">
      <h2 id="sahifa-title">Barcha maqolalar</h2>
      <p>Jami <?= count($maqolalar) ?> ta maqola · teglar: <?= implode(', ', $teglar) ?>.</p>
    </section>

    <div class="category-bar">
      <button type="button" class="category is-selected" data-kategoriya="all" aria-pressed="true">
        Barchasi (<?= count($maqolalar) ?>)
      </button>
      <?php foreach ($kategoriyalar as $kalit => $nom): ?>
        <button type="button" class="category" data-kategoriya="<?= $kalit ?>" aria-pressed="false">
          <?= $nom ?> (<?= $soni[$kalit] ?>)
        </button>
      <?php endforeach; ?>
    </div>

    <section id="maqolalar" aria-labelledby="maq-title">
      <h2 id="maq-title">Ro‘yxat</h2>
      <div class="card-grid">
        <?php foreach ($maqolalar as $m): ?>
          <?php include __DIR__ . '/../inc/kartochka.php'; ?>
        <?php endforeach; ?>
      </div>
    </section>

    <section aria-labelledby="reyting-title">
      <h2 id="reyting-title">Eng yuqori baholangan</h2>
      <ol>
        <?php foreach ($eng as $m): ?>
          <li><?= $m['sarlavha'] ?> — <?= number_format((float) $m['reyting'], 1, ',', '') ?></li>
        <?php endforeach; ?>
      </ol>
    </section>

    <section aria-labelledby="muallif-title">
      <h2 id="muallif-title">Mualliflar</h2>
      <ul>
        <?php foreach ($mualliflar as $ism => $son): ?>
          <li><?= $ism ?>: <?= $son ?> ta maqola</li>
        <?php endforeach; ?>
      </ul>
      <p>Eng faol: <?= $faolMuallif ?></p>
    </section>
  </main>

  <?php include __DIR__ . '/../inc/footer.php'; ?>
</body>
</html>
