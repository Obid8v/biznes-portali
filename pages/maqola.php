<?php
declare(strict_types=1);

require_once __DIR__ . '/../inc/sozlamalar.php';
require_once __DIR__ . '/../inc/baza.php';

$asos = '../';
$faol = 'maqolalar';

function e(string $matn): string
{
    return htmlspecialchars($matn, ENT_QUOTES, 'UTF-8');
}

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    http_response_code(400);
    $maqola = null;
} else {
    $pdo = bazaUlanish();

    // Faqat chop etilgan maqolani olamiz (qoralama ommaviy ko'rinmaydi)
    $stmt = $pdo->prepare("
        SELECT id, sarlavha, qisqa_matn, matn, kategoriya, muallif, holat, korishlar, yaratilgan_vaqt, yangilangan_vaqt
        FROM biznes_yangiliklari
        WHERE id = :id AND holat = 'chop_etilgan'
        LIMIT 1
    ");
    $stmt->execute(['id' => $id]);
    $maqola = $stmt->fetch() ?: null;

    if ($maqola) {
        $upd = $pdo->prepare("UPDATE biznes_yangiliklari SET korishlar = korishlar + 1 WHERE id = :id");
        $upd->execute(['id' => $id]);
        $maqola['korishlar'] = (int) $maqola['korishlar'] + 1;
    } else {
        http_response_code(404);
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $maqola ? e((string) $maqola['sarlavha']) : 'Maqola topilmadi' ?> — Iqtisodiyot va Biznes Portali</title>
  <link rel="stylesheet" href="../main.css">
  <link rel="stylesheet" href="../lesson5.css">
  <link rel="stylesheet" href="../lesson6.css">
  <script src="../script.js" defer></script>
</head>
<body>
  <header class="sayt-header">
    <div class="header-chap">
      <h1>Maqola tafsiloti</h1>
      <nav>
        <ul>
          <li><a href="../index.php">Bosh sahifa</a></li>
          <li><a href="maqolalar.php" class="joriy">Maqolalar</a></li>
          <li><a href="yangiliklar_boshqaruv.php">Boshqaruv</a></li>
        </ul>
      </nav>
    </div>
    <button id="rejim-tugmasi" type="button" aria-pressed="false">Tungi ko‘rinish</button>
  </header>

  <main id="asosiy">
    <?php if (!$maqola): ?>
      <section>
        <h2>Maqola topilmadi</h2>
        <p>Ushbu ID bo‘yicha chop etilgan maqola mavjud emas yoki qoralama holatida.</p>
        <p><a href="maqolalar.php">← Maqolalar ro‘yxatiga qaytish</a></p>
      </section>
    <?php else: ?>
      <?php
        $vaqtRaw = (string) ($maqola['yaratilgan_vaqt'] ?? '');
        $sana = $vaqtRaw !== '' ? date('d.m.Y H:i', strtotime($vaqtRaw)) : '';
      ?>
      <article>
        <p class="card-meta">
          <span><?= e((string) $maqola['kategoriya']) ?></span>
          <?php if ($sana !== ''): ?> · <time datetime="<?= e($vaqtRaw) ?>"><?= e($sana) ?></time><?php endif; ?>
          · <span>Muallif: <strong><?= e((string) $maqola['muallif']) ?></strong></span>
          · <span><?= (int) $maqola['korishlar'] ?> ko‘rish</span>
        </p>
        <h2><?= e((string) $maqola['sarlavha']) ?></h2>
        <?php if (!empty($maqola['qisqa_matn'])): ?>
          <p><strong><?= e((string) $maqola['qisqa_matn']) ?></strong></p>
        <?php endif; ?>
        <div>
          <?= nl2br(e((string) $maqola['matn'])) ?>
        </div>
        <p><a href="maqolalar.php">← Barcha maqolalarga qaytish</a></p>
      </article>
    <?php endif; ?>
  </main>

  <?php include __DIR__ . '/../inc/footer.php'; ?>
</body>
</html>