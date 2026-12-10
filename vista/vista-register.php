<!doctype html>
<html lang="ca">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Registra't a la pàgina web">
  <link rel="stylesheet" href="../css/output3.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Oswald:wght@600;700&display=swap"
    rel="stylesheet">
  <title>Registre</title>
</head>

<body>

  <header>
    <a href="../index.php">
      <img src="../img/logo.webp" alt="Informació Futbol Actual - Inici" class="logo">
    </a>
  </header>

  <main class="contenidor-principal">
    <h1>CREAR COMPTE</h1>

    <aside class="contenidor-esquerra">
      <img class="img-register" src="../img/balon.webp" alt="Pilota de futbol a la gespa">
    </aside>

    <section class="contenidor-dreta">

      <?php if (!empty($errors)): ?>
        <div class="errors" style="color: #ff4d4d; background-color: rgba(255, 77, 77, 0.12); border: 1px solid #ff4d4d; padding: 10px 14px; border-radius: 6px; margin-bottom: 15px; font-size: 0.9rem;">
          <ul style="margin: 0; padding-left: 18px;">
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form action="../controlador/register.php" method="POST">
        <label for="reg-usuari">Nom d'usuari</label>
        <input type="text" id="reg-usuari" name="usuari" autocomplete="username"
               value="<?= htmlspecialchars($_POST['usuari'] ?? '') ?>" required>

        <label for="reg-email">E-mail</label>
        <input type="email" id="reg-email" name="email" autocomplete="email"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>

        <label for="reg-psw">Contrasenya</label>
        <input type="password" id="reg-psw" name="psw" autocomplete="new-password" required>

        <label for="reg-cpsw">Confirmar contrasenya</label>
        <input type="password" id="reg-cpsw" name="c-psw" autocomplete="new-password" required>

        <button type="submit" class="btn-iniciar">Registrar-se</button>

        <nav class="links" aria-label="Navegació del formulari">
          <a href="../controlador/login.php">Inicia sessió</a>
          <a href="../index.php">Tornar a l'inici</a>
        </nav>

      </form>

      <span class="linia-app">O CREA UN COMPTE AMB</span>

      <section>
        <ul class="register-app">
          <li><a href=""><img src="../img/Login-apps/logo-google.webp" alt="Crear compte amb Google"></a></li>
          <li><a href=""><img src="../img/Login-apps/logo-apple.webp" alt="Crear compte amb Apple"></a></li>
          <li><a href=""><img src="../img/Login-apps/logo-twitter.webp" alt="Crear compte amb X (twitter)"></a></li>
          <li><a href=""><img src="../img/Login-apps/logo-discord.webp" alt="Crear compte amb Discord"></a></li>
        </ul>
      </section>

    </section>
  </main>

</body>

</html>