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

$pdo = bazaUlanish();

$qidiruv = trim((string) ($_GET['q'] ?? ''));
$tanlanganKat = trim((string) ($_GET['kategoriya'] ?? ''));
$sahifa = max(1, (int) ($_GET['sahifa'] ?? 1));
$harSahifada = 6;

// Kategoriyalar va jami chop etilgan maqolalar soni
$katStmt = $pdo->prepare("
    SELECT kategoriya, COUNT(*) AS soni
    FROM biznes_yangiliklari
    WHERE holat = 'chop_etilgan'
    GROUP BY kategoriya
    ORDER BY kategoriya ASC
");
$katStmt->execute();
$katQatorlar = $katStmt->fetchAll();

$kategoriyalar = [];
$jamiChopEtilgan = 0;
foreach ($katQatorlar as $row) {
    $kat = trim((string) ($row['kategoriya'] ?? 'Umumiy'));
    $son = (int) ($row['soni'] ?? 0);
    $kategoriyalar[$kat] = $son;
    $jamiChopEtilgan += $son;
}

// Dinamik WHERE (faqat prepared statement parametrlari bilan)
$where = ["holat = :holat"];
$params = ['holat' => 'chop_etilgan'];

if ($tanlanganKat !== '' && $tanlanganKat !== 'all') {
    $where[] = 'kategoriya = :kategoriya';
    $params['kategoriya'] = $tanlanganKat;
}

if ($qidiruv !== '') {
    $where[] = '(sarlavha LIKE :q OR qisqa_matn LIKE :q OR muallif LIKE :q)';
    $params['q'] = '%' . $qidiruv . '%';
}

$whereSql = implode(' AND ', $where);

// Filtrlangan jami soni
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM biznes_yangiliklari WHERE {$whereSql}");
$countStmt->execute($params);
$jamiFiltr = (int) $countStmt->fetchColumn();

$jamiSahifa = max(1, (int) ceil($jamiFiltr / $harSahifada));
if ($sahifa > $jamiSahifa) {
    $sahifa = $jamiSahifa;
}
$offset = ($sahifa - 1) * $harSahifada;

// Sahifalangan maqolalar
$sql = "
    SELECT id, sarlavha, qisqa_matn, matn, kategoriya, muallif, holat, korishlar, yaratilgan_vaqt
    FROM biznes_yangiliklari
    WHERE {$whereSql}
    ORDER BY yaratilgan_vaqt DESC, id DESC
    LIMIT :limit OFFSET :offset
";
$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) {
    $stmt->bindValue(':' . $k, $v, PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $harSahifada, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$maqolalar = $stmt->fetchAll();

// Mualliflar statistikasi (chop etilganlar bo'yicha)
$muallifStmt = $pdo->query("
    SELECT muallif, COUNT(*) AS soni
    FROM biznes_yangiliklari
    WHERE holat = 'chop_etilgan'
    GROUP BY muallif
    ORDER BY soni DESC, muallif ASC
");
$mualliflar = $muallifStmt->fetchAll();
$faolMuallif = !empty($mualliflar) ? (string) $mualliflar[0]['muallif'] : '—';

function sahifaHavolasi(int $sah, string $kat, string $q): string
{
    $query = ['sahifa' => $sah];
    if ($kat !== '' && $kat !== 'all') {
        $query['kategoriya'] = $kat;
    }
    if ($q !== '') {
        $query['q'] = $q;
    }
    return 'maqolalar.php?' . http_build_query($query);
}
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
      <h2 id="sahifa-title">Chop etilgan maqolalar</h2>
      <p>Jami <?= $jamiChopEtilgan ?> ta chop etilgan maqola · Ko‘rsatilmoqda: <?= $jamiFiltr ?> ta (sahifa <?= $sahifa ?> / <?= $jamiSahifa ?>).</p>

      <form method="get" action="maqolalar.php">
        <?php if ($tanlanganKat !== '' && $tanlanganKat !== 'all'): ?>
          <input type="hidden" name="kategoriya" value="<?= e($tanlanganKat) ?>">
        <?php endif; ?>
        <label for="q">Qidiruv:</label>
        <input id="q" name="q" type="search" value="<?= e($qidiruv) ?>" placeholder="Sarlavha, matn yoki muallif">
        <button type="submit">Izlash</button>
        <?php if ($qidiruv !== '' || ($tanlanganKat !== '' && $tanlanganKat !== 'all')): ?>
          <a href="maqolalar.php">Tozalash</a>
        <?php endif; ?>
      </form>
    </section>

    <div class="category-bar">
      <a class="category <?= ($tanlanganKat === '' || $tanlanganKat === 'all') ? 'is-selected' : '' ?>"
         href="<?= e(sahifaHavolasi(1, 'all', $qidiruv)) ?>">
        Barchasi (<?= $jamiChopEtilgan ?>)
      </a>
      <?php foreach ($kategoriyalar as $kat => $son): ?>
        <a class="category <?= $tanlanganKat === $kat ? 'is-selected' : '' ?>"
           href="<?= e(sahifaHavolasi(1, $kat, $qidiruv)) ?>">
          <?= e($kat) ?> (<?= $son ?>)
        </a>
      <?php endforeach; ?>
    </div>

    <section id="maqolalar" aria-labelledby="maq-title">
      <h2 id="maq-title">Ro‘yxat</h2>
      <?php if (empty($maqolalar)): ?>
        <p>Mos keluvchi chop etilgan maqola topilmadi.</p>
      <?php else: ?>
        <div class="card-grid">
          <?php foreach ($maqolalar as $m): ?>
            <?php
              $vaqtRaw = (string) ($m['yaratilgan_vaqt'] ?? '');
              $sana = $vaqtRaw !== '' ? date('d.m.Y H:i', strtotime($vaqtRaw)) : '';
              $qisqa = trim((string) ($m['qisqa_matn'] ?? ''));
              if ($qisqa === '') {
                  $qisqa = mb_strimwidth((string) ($m['matn'] ?? ''), 0, 160, '...', 'UTF-8');
              }
              $id = (int) $m['id'];
            ?>
            <article class="card" data-kategoriya="<?= e((string) ($m['kategoriya'] ?? 'Umumiy')) ?>">
              <div class="card-body">
                <p class="card-meta">
                  <span><?= e((string) ($m['kategoriya'] ?? 'Umumiy')) ?></span>
                  <?php if ($sana !== ''): ?> · <time datetime="<?= e($vaqtRaw) ?>"><?= e($sana) ?></time><?php endif; ?>
                  · <span><?= (int) ($m['korishlar'] ?? 0) ?> ko‘rish</span>
                </p>
                <h3><a href="maqola.php?id=<?= $id ?>"><?= e((string) ($m['sarlavha'] ?? '')) ?></a></h3>
                <p><?= e($qisqa) ?></p>
                <p class="card-author">Muallif: <strong><?= e((string) ($m['muallif'] ?? 'Noma\'lum')) ?></strong></p>
                <p><a href="maqola.php?id=<?= $id ?>">To‘liq o‘qish →</a></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <?php if ($jamiSahifa > 1): ?>
          <nav aria-label="Sahifalash" class="pagination">
            <?php if ($sahifa > 1): ?>
              <a href="<?= e(sahifaHavolasi($sahifa - 1, $tanlanganKat, $qidiruv)) ?>">← Oldingi</a>
            <?php endif; ?>
            <?php for ($p = 1; $p <= $jamiSahifa; $p++): ?>
              <?php if ($p === $sahifa): ?>
                <strong aria-current="page"><?= $p ?></strong>
              <?php else: ?>
                <a href="<?= e(sahifaHavolasi($p, $tanlanganKat, $qidiruv)) ?>"><?= $p ?></a>
              <?php endif; ?>
            <?php endfor; ?>
            <?php if ($sahifa < $jamiSahifa): ?>
              <a href="<?= e(sahifaHavolasi($sahifa + 1, $tanlanganKat, $qidiruv)) ?>">Keyingi →</a>
            <?php endif; ?>
          </nav>
        <?php endif; ?>
      <?php endif; ?>
    </section>

    <section aria-labelledby="muallif-title">
      <h2 id="muallif-title">Mualliflar</h2>
      <?php if (empty($mualliflar)): ?>
        <p>Ma’lumot yo‘q.</p>
      <?php else: ?>
        <ul>
          <?php foreach ($mualliflar as $mRow): ?>
            <li><?= e((string) $mRow['muallif']) ?>: <?= (int) $mRow['soni'] ?> ta maqola</li>
          <?php endforeach; ?>
        </ul>
        <p>Eng faol: <strong><?= e($faolMuallif) ?></strong></p>
      <?php endif; ?>
    </section>
  </main>

  <?php include __DIR__ . '/../inc/footer.php'; ?>
</body>
</html>