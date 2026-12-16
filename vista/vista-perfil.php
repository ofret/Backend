<!-- Oriol Fret -->
<!DOCTYPE html>
<html lang="ca">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>El meu Perfil</title>
  <link rel="stylesheet" href="../css/output.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Oswald:wght@600;700&display=swap" rel="stylesheet">
</head>

<body>
  <header>
    <a href="../index.php">
      <img src="../img/logo.webp" alt="Informació Futbol Actual - Inici" class="logo">
    </a>
  </header>

  <main class="contenidor-principal">
    <h1>EL MEU PERFIL</h1>

    <aside class="contenidor-esquerra perfil-esquerra">
      <img src="../<?= htmlspecialchars($usuari['avatar'] ?? 'img/avatars/default.webp') ?>"
           alt="Avatar de <?= htmlspecialchars($usuari['nom_usuari']) ?>"
           class="avatar-gran">
      <p class="perfil-nom-rol"><?= htmlspecialchars($usuari['nom_usuari']) ?> (<?= strtoupper($usuari['rol']) ?>)</p>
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

      <?php if (!empty($exit)): ?>
        <div class="alerta-exit">
          <?= htmlspecialchars($exit) ?>
        </div>
      <?php endif; ?>

      <form action="../controlador/perfil.php" method="POST" enctype="multipart/form-data">
        <label for="nom_usuari">Nom d'usuari</label>
        <input type="text" id="nom_usuari" name="nom_usuari" value="<?= htmlspecialchars($usuari['nom_usuari']) ?>" required>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($usuari['email']) ?>" required>

        <label for="avatar">Canviar foto de perfil</label>
        <div class="fila-avatar-input">
        <input type="file" id="avatar" name="avatar" accept="image/*">

        <?php if (($usuari['avatar'] ?? 'img/avatars/default.webp') !== 'img/avatars/default.webp'): ?>
          <button type="submit" name="eliminar_avatar" class="boto-treure-avatar"
                  onclick="return confirm('Segur que vols treure la teva foto de perfil?');">
            ELIMINAR
          </button>
        <?php endif; ?>
        </div>

        <hr class="separador-form">

        <label for="pass_actual">Contrasenya actual</label>
        <input type="password" id="pass_actual" name="pass_actual">

        <label for="pass_nova">Nova contrasenya</label>
        <input type="password" id="pass_nova" name="pass_nova">

        <label for="pass_confirm">Confirma nova contrasenya</label>
        <input type="password" id="pass_confirm" name="pass_confirm">

        <button type="submit" class="btn-iniciar">Desar Canvis</button>

        <nav class="links">
          <a href="../index.php">Tornar a l'inici</a>
        </nav>
      </form>
    </section>
  </main>
</body>

</html>