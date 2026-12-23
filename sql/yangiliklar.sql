<?php
declare(strict_types=1);

// Barcha chop etilgan maqolalar sahifasi (MySQL bilan ulangan)
require_once __DIR__ . '/../inc/sozlamalar.php';
require_once __DIR__ . '/../inc/baza.php';

$asos = '../';
$faol = 'maqolalar';

// Xavfsiz chiqarish uchun yordamchi funksiya
function e(string $matn): string
{
    return htmlspecialchars($matn, ENT_QUOTES, 'UTF-8');
}

// MySQL dan faqat 'chop_etilgan' maqolalarni olish
$pdo = bazaUlanish();
$stmt = $pdo->prepare("
    SELECT id, sarlavha, qisqa_matn, matn, kategoriya, muallif, holat, yaratilgan_vaqt
    FROM biznes_yangiliklari
    WHERE holat = :holat
    ORDER BY yaratilgan_vaqt DESC, id DESC
");
$stmt->execute(['holat' => 'chop_etilgan']);
$maqolalar = $stmt->fetchAll();

// Kategoriyalarni bazadan olingan maqolalar asosida sanash
$kategoriyalar = [];
$soni = [];
foreach ($maqolalar as $m) {
    $kat = trim((string) ($m['kategoriya'] ?? 'Umumiy'));
    if ($kat === '') {
        $kat = 'Umumiy';
    }
    $kategoriyalar[$kat] = $kat;
    $soni[$kat] = ($soni[$kat] ?? 0) + 1;
}
ksort($kategoriyalar);

// Mualliflar statistikasi
$mualliflar = [];
foreach ($maqolalar as $m) {
    $ism = trim((string) ($m['muallif'] ?? 'Noma\'lum'));
    if ($ism === '') {
        $ism = 'Noma\'lum';
    }
    $mualliflar[$ism] = ($mualliflar[$ism] ?? 0) + 1;
}
arsort($mualliflar);
$faolMuallif = $mualliflar ? array_key_first($mualliflar) : '—';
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
          <li><a href="yangiliklar_boshqaruv.php">Boshqaruv</a></li>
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
      <p>Jami <?= count($maqolalar) ?> ta chop etilgan maqola (MySQL bazasidan).</p>
    </section>

    <div class="category-bar">
      <button type="button" class="category is-selected" data-kategoriya="all" aria-pressed="true">
        Barchasi (<?= count($maqolalar) ?>)
      </button>
      <?php foreach ($kategoriyalar as $kalit => $nom): ?>
        <button type="button" class="category" data-kategoriya="<?= e($kalit) ?>" aria-pressed="false">
          <?= e($nom) ?> (<?= $soni[$kalit] ?>)
        </button>
      <?php endforeach; ?>
    </div>

    <section id="maqolalar" aria-labelledby="maq-title">
      <h2 id="maq-title">Ro‘yxat</h2>
      <?php if (empty($maqolalar)): ?>
        <p>Hozircha chop etilgan maqolalar yo‘q.</p>
      <?php else: ?>
        <div class="card-grid">
          <?php foreach ($maqolalar as $m): ?>
            <?php
              $sana = !empty($m['yaratilgan_vaqt']) ? date('d.m.Y', strtotime((string) $m['yaratilgan_vaqt'])) : '';
              $qisqa = trim((string) ($m['qisqa_matn'] ?? ''));
              if ($qisqa === '') {
                  $qisqa = mb_strimwidth((string) ($m['matn'] ?? ''), 0, 160, '...', 'UTF-8');
              }
            ?>
            <article class="card" data-kategoriya="<?= e((string) ($m['kategoriya'] ?? 'Umumiy')) ?>">
              <div class="card-body">
                <p class="card-meta">
                  <span><?= e((string) ($m['kategoriya'] ?? 'Umumiy')) ?></span>
                  <?php if ($sana): ?> · <span><?= e($sana) ?></span><?php endif; ?>
                </p>
                <h3><?= e((string) ($m['sarlavha'] ?? '')) ?></h3>
                <p><?= e($qisqa) ?></p>
                <p class="card-author">Muallif: <strong><?= e((string) ($m['muallif'] ?? 'Noma\'lum')) ?></strong></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <section aria-labelledby="muallif-title">
      <h2 id="muallif-title">Mualliflar</h2>
      <?php if (empty($mualliflar)): ?>
        <p>Ma’lumot yo‘q.</p>
      <?php else: ?>
        <ul>
          <?php foreach ($mualliflar as $ism => $son): ?>
            <li><?= e($ism) ?>: <?= $son ?> ta maqola</li>
          <?php endforeach; ?>
        </ul>
        <p>Eng faol: <strong><?= e($faolMuallif) ?></strong></p>
      <?php endif; ?>
    </section>
  </main>

  <?php include __DIR__ . '/../inc/footer.php'; ?>
</body>
</html>