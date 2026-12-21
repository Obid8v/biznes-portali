<?php
// Bitta maqola kartochkasi. foreach ichida
// ulanadi: $m — joriy maqola, $asos — yo'l prefiksi.
$asos = $asos ?? '';
$rasm = $asos . 'images/business_analytics.jpg';
?>
<article class="card"
         data-kategoriya="<?= htmlspecialchars(implode(' ', $m['kategoriya']), ENT_QUOTES, 'UTF-8') ?>">
  <img class="card-cover" src="<?= htmlspecialchars($rasm, ENT_QUOTES, 'UTF-8') ?>"
       alt="" width="384" height="188" loading="lazy">
  <p class="tag"><?= htmlspecialchars($m['teg'], ENT_QUOTES, 'UTF-8') ?></p>
  <h3><?= htmlspecialchars($m['sarlavha'], ENT_QUOTES, 'UTF-8') ?></h3>
  <p><?= htmlspecialchars($m['tavsif'], ENT_QUOTES, 'UTF-8') ?></p>
  <footer class="author">
    <span class="avatar"><?= htmlspecialchars($m['avatar'], ENT_QUOTES, 'UTF-8') ?></span>
    <strong><?= htmlspecialchars($m['muallif'], ENT_QUOTES, 'UTF-8') ?></strong>
    <small>
      <time datetime="<?= htmlspecialchars($m['sana'], ENT_QUOTES, 'UTF-8') ?>">
        <?= htmlspecialchars($m['sanaMatn'], ENT_QUOTES, 'UTF-8') ?>
      </time> ·
      <?= (int) $m['vaqt'] ?> daqiqa
    </small>
  </footer>
  <p class="card-meta">
    <span class="read-label"><?= htmlspecialchars($m['yorliq'], ENT_QUOTES, 'UTF-8') ?></span>
    <span class="rating" aria-label="Reyting: <?= number_format((float) $m['reyting'], 1, ',', '') ?> / 5">
      <?php for ($i = 1; $i <= 5; $i++): ?>
        <?= $i <= round((float) $m['reyting']) ? '★' : '☆' ?>
      <?php endfor; ?>
    </span>
  </p>
  <button class="kuzat-tugma" type="button" aria-pressed="false">
    Belgilash
  </button>
</article>