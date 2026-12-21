<?php
// Bosh sahifa (A11: massivlar)
require_once __DIR__ . '/inc/sozlamalar.php';
require_once __DIR__ . '/inc/malumotlar.php';
require_once __DIR__ . '/inc/tayyorlash.php';

// 01 Eng so'nggi 3 ta maqola: sana bo'yicha kamayish
$songgi = $maqolalar;
usort($songgi, fn($a, $b) => $b['sana'] <=> $a['sana']);
$songgi = array_slice($songgi, 0, 3);

// 02 Statistika: massiv funksiyalari bilan
$maqolaSoni = count($maqolalar);
$jamiSoz = array_sum(array_column($maqolalar, 'sozlar'));
$ortachaVaqt = round(array_sum(array_column($maqolalar, 'vaqt')) / $maqolaSoni, 1);

// 03 Yangiliklar sahifalash (1-sahifa, 3 tadan)
$bittada = defined('YANGILIK_BETDA') ? YANGILIK_BETDA : 3;
$joriyBet = 1;
$betYangiliklari = array_slice($yangiliklar, ($joriyBet - 1) * $bittada, $bittada);

// 04 Kartochka shabloni uchun yo'l prefiksi
$asos = '';
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iqtisodiyot va Biznes Portali</title>
  <link rel="icon" type="image/x-icon" href="favicon.ico">
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="main.css">
  <link rel="stylesheet" href="lesson5.css">
  <link rel="stylesheet" href="lesson6.css">
  <script src="script.js" defer></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
  <script src="lesson6.js" defer></script>
</head>
<body>

  <header class="sayt-header">
    <div class="header-chap">
      <h1>Iqtisodiyot va Biznes Tahlillari Portali</h1>
      <nav>
        <ul>
          <li><a href="index.php" class="joriy">Bosh sahifa</a></li>
          <li><a href="pages/maqolalar.php">Maqolalar</a></li>
          <li><a href="#yangiliklar">Yangiliklar</a></li>
          <li><a href="#wiki">Wiki</a></li>
          <li><a href="register.html">Ro‘yxatdan o‘tish</a></li>
          <li><a href="user.html">Foydalanuvchi</a></li>
        </ul>
      </nav>
    </div>
    <button id="rejim-tugmasi" type="button" aria-pressed="false">Tungi ko‘rinish</button>
  </header>

  <main>
    <section id="intro">
      <h2>Portal statistikasi</h2>
      <p>
        Jami maqolalar: <strong><?= $maqolaSoni ?> ta</strong> ·
        Umumiy hajm: <strong><?= number_format($jamiSoz, 0, ',', ' ') ?> so‘z</strong> ·
        O‘rtacha o‘qish vaqti: <strong><?= $ortachaVaqt ?> daqiqa</strong>
      </p>
    </section>

    <section id="maqolalar">
      <h2>Eng so‘nggi maqolalar</h2>
      <div class="category-bar">
        <button type="button" class="category is-selected" data-kategoriya="all" aria-pressed="true">Barchasi</button>
        <?php foreach ($kategoriyalar as $kalit => $nom): ?>
          <button type="button" class="category" data-kategoriya="<?= $kalit ?>" aria-pressed="false">
            <?= $nom ?>
          </button>
        <?php endforeach; ?>
      </div>

      <div class="card-grid">
        <?php foreach ($songgi as $m): ?>
          <?php include __DIR__ . '/inc/kartochka.php'; ?>
        <?php endforeach; ?>
      </div>

      <p><a class="button button-soft" href="pages/maqolalar.php">Barcha maqolalar (<?= $maqolaSoni ?>)</a></p>
    </section>

    <section id="yangiliklar">
      <h2>So‘nggi yangiliklar</h2>
      <ol class="news-list">
        <?php foreach ($betYangiliklari as $y): ?>
          <li>
            <article class="news-item">
              <p class="tag"><?= $y['tag'] ?></p>
              <h3><?= $y['sarlavha'] ?></h3>
              <p class="meta">Tahlil · <?= $y['vaqt'] ?> daqiqa</p>
            </article>
          </li>
        <?php endforeach; ?>
      </ol>
    </section>

    <section id="wiki">
      <h2>IT va Biznes Wiki</h2>
      <dl>
        <?php foreach ($wiki as $atama => $izoh): ?>
          <dt><?= $atama ?></dt>
          <dd><?= $izoh ?></dd>
        <?php endforeach; ?>
      </dl>
      <dl class="wiki-extra" id="wiki-qoshimcha">
        <?php foreach ($wikiYana as $atama => $izoh): ?>
          <dt><?= $atama ?></dt>
          <dd><?= $izoh ?></dd>
        <?php endforeach; ?>
      </dl>
    </section>
  </main>

  <?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>