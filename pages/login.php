<?php
declare(strict_types=1);

require_once __DIR__ . '/../inc/auth.php';

if (adminKirganmi()) {
    header('Location: yangiliklar_boshqaruv.php');
    exit;
}

$xato = '';
$qolganSekund = loginBloklanganmi();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($qolganSekund > 0) {
        http_response_code(429);
        $daqiqa = (int) ceil($qolganSekund / 60);
        $xato = "Kirishga urinishlar vaqtincha cheklandi. {$daqiqa} daqiqa ({$qolganSekund} soniya) kutib, qayta urinib ko‘ring.";
    } elseif (!csrfTekshir($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        $xato = 'Xavfsizlik tokeni (CSRF) noto‘g‘ri. Sahifani yangilab qayta urinib ko‘ring.';
    } else {
        $login = trim((string) ($_POST['login'] ?? ''));
        $parol = (string) ($_POST['parol'] ?? '');

        if (adminTekshir($login, $parol)) {
            loginXatolarniTozala();
            session_regenerate_id(true);
            $_SESSION['admin_kirgan'] = true;
            $_SESSION['admin_login'] = $login;
            header('Location: yangiliklar_boshqaruv.php');
            exit;
        }

        loginXatoQaydEt();
        $qolganSekund = loginBloklanganmi();
        if ($qolganSekund > 0) {
            http_response_code(429);
            $daqiqa = (int) ceil($qolganSekund / 60);
            $xato = "Ko‘p marta noto‘g‘ri urinish bo‘ldi. Kirish {$daqiqa} daqiqaga bloklandi.";
        } else {
            http_response_code(401);
            $xato = 'Login yoki parol noto‘g‘ri.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin kirish — Iqtisodiyot va Biznes Portali</title>
  <link rel="icon" type="image/x-icon" href="../favicon.ico">
  <link rel="stylesheet" href="../main.css">
  <link rel="stylesheet" href="../lesson5.css">
  <link rel="stylesheet" href="../lesson6.css">
  <script src="../script.js" defer></script>
</head>
<body>
  <header class="sayt-header">
    <div class="header-chap">
      <h1>Admin kirish</h1>
      <nav>
        <ul>
          <li><a href="../index.php">Bosh sahifa</a></li>
          <li><a href="maqolalar.php">Maqolalar</a></li>
          <li><a href="yangiliklar_boshqaruv.php">Boshqaruv</a></li>
        </ul>
      </nav>
    </div>
    <button id="rejim-tugmasi" type="button" aria-pressed="false">Tungi ko‘rinish</button>
  </header>

  <main id="asosiy">
    <section aria-labelledby="login-title">
      <h2 id="login-title">Boshqaruv paneliga kirish</h2>

      <?php if ($xato !== ''): ?>
        <p role="alert"><strong><?= htmlspecialchars($xato, ENT_QUOTES, 'UTF-8') ?></strong></p>
      <?php endif; ?>

      <form method="post" action="login.php">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
        <p>
          <label for="login">Login</label><br>
          <input id="login" name="login" type="text" required autocomplete="username" <?= $qolganSekund > 0 ? 'disabled' : '' ?>>
        </p>
        <p>
          <label for="parol">Parol</label><br>
          <input id="parol" name="parol" type="password" required autocomplete="current-password" <?= $qolganSekund > 0 ? 'disabled' : '' ?>>
        </p>
        <button type="submit" <?= $qolganSekund > 0 ? 'disabled' : '' ?>>Kirish</button>
      </form>
      <p><small>Kirish ma’lumotlari muhit o‘zgaruvchisi yoki konfiguratsiya orqali tekshiriladi.</small></p>
    </section>
  </main>

  <?php include __DIR__ . '/../inc/footer.php'; ?>
</body>
</html>