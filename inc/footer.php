<?php
require_once __DIR__ . '/malumotlar.php';

$asos = $asos ?? '';
$faol = $faol ?? '';
$kun = $haftaKunlari[(int) date('N')];
$bugun = date('j') . '-' . $oylar[(int) date('n')];
?>
<footer id="contact">
  <p>Muallif: Obidov Islombek</p>
  <p>Email: <a href="mailto:obidovislombek@gmail.com">obidovislombek@gmail.com</a></p>
  <p>
    <a href="<?= $asos ?>pages/maqolalar.php"<?= $faol === 'maqolalar' ? ' aria-current="page"' : '' ?>>Maqolalar</a>
  </p>
  <p>Bugun <?= $bugun ?>, <?= $kun ?>. &copy; 2026 Iqtisodiyot va Biznes Portali</p>
</footer>