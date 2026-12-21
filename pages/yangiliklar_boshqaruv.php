<?php
declare(strict_types=1);

require_once __DIR__ . '/../inc/sozlamalar.php';
require_once __DIR__ . '/../classes/Yangilik.php';

$asos = '../';
$faol = 'maqolalar';

$xabar = '';
$xato = '';
$tahrir = null;
$qidiruv = trim((string) ($_GET['q'] ?? ''));

try {
    $yangilik = new Yangilik();

    // Tahrirlash uchun yozuvni yuklash
    if (isset($_GET['tahrir'])) {
        $editId = (int) $_GET['tahrir'];
        if ($editId > 0) {
            $tahrir = $yangilik->topish($editId);
        }
    }

    // POST so'rovlar: qo'shish, yangilash, o'chirish
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $amal = (string) ($_POST['amal'] ?? '');

        if ($amal === 'ochirish') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0 && $yangilik->ochirish($id)) {
                header('Location: yangiliklar_boshqaruv.php?msg=ochirildi');
                exit;
            }
            $xato = 'Maqolani o‘chirishda xatolik yuz berdi.';
        } else {
            $data = [
                'sarlavha'   => (string) ($_POST['sarlavha'] ?? ''),
                'kategoriya' => (string) ($_POST['kategoriya'] ?? 'Biznes'),
                'muallif'    => (string) ($_POST['muallif'] ?? 'Obidov Islombek'),
                'qisqa_matn' => (string) ($_POST['qisqa_matn'] ?? ''),
                'matn'       => (string) ($_POST['matn'] ?? ''),
                'holat'      => (string) ($_POST['holat'] ?? 'chop_etilgan'),
            ];

            if (trim($data['sarlavha']) === '' || trim($data['matn']) === '') {
                $xato = 'Sarlavha va asosiy matnni to‘ldiring.';
            } elseif ($amal === 'yangilash') {
                $id = (int) ($_POST['id'] ?? 0);
                if ($id > 0 && $yangilik->yangilash($id, $data)) {
                    header('Location: yangiliklar_boshqaruv.php?msg=yangilandi');
                    exit;
                }
                $xato = 'Maqolani yangilashda xatolik yuz berdi.';
            } else {
                if (trim($data['qisqa_matn']) === '') {
                    $data['qisqa_matn'] = mb_substr(trim($data['matn']), 0, 160);
                }
                $yangilik->qoshish($data);
                header('Location: yangiliklar_boshqaruv.php?msg=qoshildi');
                exit;
            }
        }
    }

    if (isset($_GET['msg'])) {
        $xabar = match ($_GET['msg']) {
            'qoshildi'   => 'Yangi biznes yangiligi bazaga qo‘shildi.',
            'yangilandi' => 'Maqola muvaffaqiyatli yangilandi.',
            'ochirildi'  => 'Maqola o‘chirildi.',
            default      => '',
        };
    }

    $royxat = $yangilik->barchasi($qidiruv);
} catch (Throwable $e) {
    $royxat = [];
    $xato = 'Baza bilan ishlashda xato: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Biznes yangiliklari (CRUD) — Iqtisodiyot va Biznes Portali</title>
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
      <h1>Biznes yangiliklari</h1>
      <nav>
        <ul>
          <li><a href="../index.php">Bosh sahifa</a></li>
          <li><a href="maqolalar.php">Maqolalar</a></li>
          <li><a href="yangiliklar_boshqaruv.php" class="joriy">CRUD boshqaruv</a></li>
        </ul>
      </nav>
    </div>
    <button id="rejim-tugmasi" type="button" aria-pressed="false">Tungi ko‘rinish</button>
  </header>

  <main id="asosiy">
    <?php if ($xabar !== ''): ?>
      <p role="status"><strong><?= htmlspecialchars($xabar, ENT_QUOTES, 'UTF-8') ?></strong></p>
    <?php endif; ?>

    <?php if ($xato !== ''): ?>
      <p role="alert"><strong><?= htmlspecialchars($xato, ENT_QUOTES, 'UTF-8') ?></strong></p>
    <?php endif; ?>

    <section aria-labelledby="forma-sarlavha">
      <h2 id="forma-sarlavha"><?= $tahrir ? 'Maqolani tahrirlash #' . (int) $tahrir['id'] : 'Yangi maqola qo‘shish' ?></h2>
      <form method="post" action="yangiliklar_boshqaruv.php">
        <input type="hidden" name="amal" value="<?= $tahrir ? 'yangilash' : 'qoshish' ?>">
        <?php if ($tahrir): ?>
          <input type="hidden" name="id" value="<?= (int) $tahrir['id'] ?>">
        <?php endif; ?>

        <p>
          <label for="sarlavha">Sarlavha</label><br>
          <input id="sarlavha" name="sarlavha" type="text" required
                 value="<?= htmlspecialchars((string) ($tahrir['sarlavha'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </p>

        <p>
          <label for="kategoriya">Kategoriya</label><br>
          <input id="kategoriya" name="kategoriya" type="text"
                 value="<?= htmlspecialchars((string) ($tahrir['kategoriya'] ?? 'Biznes'), ENT_QUOTES, 'UTF-8') ?>">
        </p>

        <p>
          <label for="muallif">Muallif</label><br>
          <input id="muallif" name="muallif" type="text"
                 value="<?= htmlspecialchars((string) ($tahrir['muallif'] ?? 'Obidov Islombek'), ENT_QUOTES, 'UTF-8') ?>">
        </p>

        <p>
          <label for="holat">Holat</label><br>
          <select id="holat" name="holat">
            <?php $joriyHolat = $tahrir['holat'] ?? 'chop_etilgan'; ?>
            <option value="chop_etilgan" <?= $joriyHolat === 'chop_etilgan' ? 'selected' : '' ?>>Chop etilgan</option>
            <option value="qoralama" <?= $joriyHolat === 'qoralama' ? 'selected' : '' ?>>Qoralama</option>
          </select>
        </p>

        <p>
          <label for="qisqa_matn">Qisqa matn</label><br>
          <input id="qisqa_matn" name="qisqa_matn" type="text"
                 value="<?= htmlspecialchars((string) ($tahrir['qisqa_matn'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </p>

        <p>
          <label for="matn">Asosiy matn</label><br>
          <textarea id="matn" name="matn" rows="5" required><?= htmlspecialchars((string) ($tahrir['matn'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
        </p>

        <button type="submit"><?= $tahrir ? 'Saqlash (Yangilash)' : 'Qo‘shish' ?></button>
        <?php if ($tahrir): ?>
          <a href="yangiliklar_boshqaruv.php">Bekor qilish</a>
        <?php endif; ?>
      </form>
    </section>

    <section aria-labelledby="royxat-sarlavha">
      <h2 id="royxat-sarlavha">Bazadagi yangiliklar (<?= count($royxat) ?> ta)</h2>

      <form method="get" action="yangiliklar_boshqaruv.php">
        <label for="q">Qidiruv:</label>
        <input id="q" name="q" type="search" value="<?= htmlspecialchars($qidiruv, ENT_QUOTES, 'UTF-8') ?>" placeholder="Sarlavha yoki muallif">
        <button type="submit">Izlash</button>
        <?php if ($qidiruv !== ''): ?>
          <a href="yangiliklar_boshqaruv.php">Tozalash</a>
        <?php endif; ?>
      </form>

      <?php if (empty($royxat)): ?>
        <p>Hozircha yozuv topilmadi.</p>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Sarlavha</th>
              <th>Kategoriya</th>
              <th>Muallif</th>
              <th>Holat</th>
              <th>Amallar</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($royxat as $qator): ?>
              <tr>
                <td><?= (int) $qator['id'] ?></td>
                <td>
                  <strong><?= htmlspecialchars((string) $qator['sarlavha'], ENT_QUOTES, 'UTF-8') ?></strong><br>
                  <small><?= htmlspecialchars((string) $qator['qisqa_matn'], ENT_QUOTES, 'UTF-8') ?></small>
                </td>
                <td><?= htmlspecialchars((string) $qator['kategoriya'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string) $qator['muallif'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string) $qator['holat'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                  <a href="yangiliklar_boshqaruv.php?tahrir=<?= (int) $qator['id'] ?>">Tahrirlash</a>
                  <form method="post" action="yangiliklar_boshqaruv.php" style="display:inline"
                        onsubmit="return confirm('Ushbu maqolani o‘chirasizmi?');">
                    <input type="hidden" name="amal" value="ochirish">
                    <input type="hidden" name="id" value="<?= (int) $qator['id'] ?>">
                    <button type="submit">O‘chirish</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </section>
  </main>

  <?php include __DIR__ . '/../inc/footer.php'; ?>
</body>
</html>