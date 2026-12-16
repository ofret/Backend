<!-- Oriol Fret -->
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestió dels Meus Partits</title>
    <link rel="stylesheet" href="../css/output2.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Oswald:wght@600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="capcalera">
        <a href="../index.php"><img src="../img/logo.webp" alt="Inici" class="logo"></a>
        <nav class="usuari">
            <a href="../index.php" class="boto">TORNAR A L'INICI</a>
            <a href="tancar-sessio.php" class="boto">TANCAR SESSIÓ</a>
        </nav>
    </header>

    <main class="contenidor">
        <h1>GESTIÓ DELS MEUS PARTITS</h1>

        <?php if (!empty($missatge)): ?>
            <div class="alerta-exit">
                <?= htmlspecialchars($missatge) ?>
            </div>
        <?php endif; ?>

        <!-- FORMULARI PER AFEGIR O EDITAR PARTIT -->
        <section id="form-partit" class="targeta seccio-admin">
            <h2><?= $partitAEditar ? 'EDITAR PARTIT #' . $partitAEditar['id'] : 'AFEGIR NOU PARTIT' ?></h2>
            <form action="gestio-partits.php" method="POST" class="form-partit-admin">
                <input type="hidden" name="accio" value="<?= $partitAEditar ? 'editar_partit' : 'afegir_partit' ?>">
                <?php if ($partitAEditar): ?>
                    <input type="hidden" name="partit_id" value="<?= $partitAEditar['id'] ?>">
                <?php endif; ?>

                <input type="text" name="titol" placeholder="Títol (ex: FINAL - CHAMPIONS<br><br>BARÇA vs ARSENAL)" 
                       value="<?= htmlspecialchars($partitAEditar['titol'] ?? '') ?>" required>
                <input type="text" name="resultat" placeholder="Resultat (ex: 3 - 2)" 
                       value="<?= htmlspecialchars($partitAEditar['resultat'] ?? '') ?>" required>
                <input type="text" name="escut1" placeholder="Ruta escut 1 (ex: ../img/Escuts/España/escut-barça.webp)" 
                       value="<?= htmlspecialchars($partitAEditar['escut1'] ?? '') ?>" required>
                <input type="text" name="alt1" placeholder="Alt escut 1 (ex: Escut Barça)" 
                       value="<?= htmlspecialchars($partitAEditar['alt1'] ?? '') ?>" required>
                <input type="text" name="escut2" placeholder="Ruta escut 2 (ex: ../img/Escuts/Inglaterra/escut-arsenal.webp)" 
                       value="<?= htmlspecialchars($partitAEditar['escut2'] ?? '') ?>" required>
                <input type="text" name="alt2" placeholder="Alt escut 2 (ex: Escut Arsenal)" 
                       value="<?= htmlspecialchars($partitAEditar['alt2'] ?? '') ?>" required>

                <div class="accions-form-admin">
                    <button type="submit" class="boto"><?= $partitAEditar ? 'Desar Canvis' : 'Afegir Partit' ?></button>
                    <?php if ($partitAEditar): ?>
                        <a href="gestio-partits.php" class="boto boto-secundari">Cancel·lar</a>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        <!-- LLISTAT DELS PARTITS DE L'USUARI PER EDITAR O ELIMINAR -->
        <section class="targeta">
            <h2>ELS MEUS PARTITS</h2>
            <?php if (empty($elsMeusPartits)): ?>
                <p>Encara no has publicat cap partit.</p>
            <?php else: ?>
                <ul class="llista-partits-admin">
                    <?php foreach ($elsMeusPartits as $p): ?>
                        <li class="item-partit-admin">
                            <span><?= strip_tags($p['titol']) ?> — <strong><?= htmlspecialchars($p['resultat']) ?></strong></span>
                            <div class="accions-taula">
                                <a href="gestio-partits.php?editar_partit=<?= $p['id'] ?>#form-partit" class="boto">Editar</a>
                                <form action="gestio-partits.php" method="POST" onsubmit="return confirm('Segur que vols eliminar aquest partit?');" class="form-inline">
                                    <input type="hidden" name="accio" value="eliminar_partit">
                                    <input type="hidden" name="partit_id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="boto boto-perill">Eliminar</button>
                                </form>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </main>
</body>