<!-- Oriol Fret -->
<!DOCTYPE html>
<html lang="ca">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Inicia Sessió a la pàgina web">
  <link rel="stylesheet" href="../css/output.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Oswald:wght@600;700&display=swap"
    rel="stylesheet">
  <title>Login</title>
  <?php if (!empty($mostrarCaptcha)): ?>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <?php endif; ?>
</head>

<body>

  <header>
    <a href="../index.php">
      <img src="../img/logo.webp" alt="Informació Futbol Actual - Inici" class="logo">
    </a>
  </header>

  <main class="contenidor-principal">
    <h1>INICIAR SESSIÓ</h1>

    <aside class="contenidor-esquerra">
      <img class="img-login" src="../img/balon.webp" alt="Pilota de futbol a la gespa">
    </aside>

    <section class="contenidor-dreta">

      <?php if (!empty($errors)): ?>
        <div class="alerta-error">
          <ul>
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form action="../controlador/login.php" method="POST">
        <label for="login-email">E-mail</label>
        <input type="email" id="login-email" name="email" autocomplete="email"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>

        <label for="login-password">Contrasenya</label>
        <input type="password" id="login-password" name="password" autocomplete="current-password" required>

        <div class="grup-checkbox">
          <input type="checkbox" id="recordam" name="recordam">
          <label for="recordam">Recorda'm</label>
        </div>

        <?php if (!empty($mostrarCaptcha)): ?>
          <div class="bloc-recaptcha">
            <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars(RECAPTCHA_SITE_KEY) ?>"></div>
          </div>
        <?php endif; ?>

        <button type="submit" class="btn-iniciar">Iniciar Sessió</button>

        <nav class="links" aria-label="Navegació del formulari">
          <a href="../controlador/register.php">Crear compte</a>
          <a href="#">Has oblidat la contrasenya?</a>
          <a href="../index.php">Tornar a l'inici</a>
        </nav>

      </form>

      <span class="linia-app">O CREA UN COMPTE AMB</span>

      <section>
        <ul class="register-app">
          <li><a href=""><img src="../img/Login-apps/logo-google.webp" alt="Crear compte amb Google"></a></li>
          <li><a href="../controlador/github-callback.php"><img src="../img/Login-apps/logo-github.webp" alt="Inicia sessió amb GitHub"></a></li>
          <li><a href=""><img src="../img/Login-apps/logo-twitter.webp" alt="Crear compte amb X (twitter)"></a></li>
          <li><a href=""><img src="../img/Login-apps/logo-discord.webp" alt="Crear compte amb Discord"></a></li>
        </ul>
      </section>

    </section>
  </main>

</body>

</html>