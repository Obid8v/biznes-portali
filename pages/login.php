<?php
declare(strict_types=1);

require_once __DIR__ . '/../inc/auth.php';

if (adminKirganmi()) {
    header('Location: yangiliklar_boshqaruv.php');
    exit;
}

$xato = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfTekshir($_POST['csrf_token'] ?? null)) {
        $xato = 'Xavfsizlik tokeni (CSRF) noto‘g‘ri. Sahifani yangilab qayta urinib ko‘ring.';
    } else {
        $login = trim((string) ($_POST['login'] ?? ''));
        $parol = (string) ($_POST['parol'] ?? '');

        if (adminTekshir($login, $parol)) {
            session_regenerate_id(true);
            $_SESSION['admin_kirgan'] = true;
            $_SESSION['admin_login'] = $login;
            header('Location: yangiliklar_boshqaruv.php');
            exit;
        }
        $xato = 'Login yoki parol noto‘g‘ri.';
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin kirish — Iqtisodiyot va Biznes Portali</title>
  <link rel="stylesheet" href="../main.css">
  <link rel="stylesheet" href="../lesson5.css">
  <link rel="stylesheet" href="../lesson6.css">
</head>
<body>
  <header class="sayt-header">
    <div class="header-chap">
      <h1>Admin kirish</h1>
      <nav>
        <ul>
          <li><a href="../index.php">Bosh sahifa</a></li>
          <li><a href="maqolalar.php">Maqolalar</a></li>
        </ul>
      </nav>
    </div>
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
          <input id="login" name="login" type="text" required autocomplete="username">
        </p>
        <p>
          <label for="parol">Parol</label><br>
          <input id="parol" name="parol" type="password" required autocomplete="current-password">
        </p>
        <button type="submit">Kirish</button>
      </form>
      <p><small>Demo kirish: <strong>admin</strong> / <strong>admin123</strong></small></p>
    </section>
  </main>

  <?php include __DIR__ . '/../inc/footer.php'; ?>
</body>
</html>