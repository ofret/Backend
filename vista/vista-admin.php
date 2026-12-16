<!-- Oriol Fret -->
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panell d'Administrador</title>
    <link rel="stylesheet" href="../css/output2.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Oswald:wght@600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="capcalera">
        <a href="../index.php"><img src="../img/logo.webp" alt="Inici" class="logo"></a>
        <nav class="usuari">
            <a href="../index.php" class="boto">TORNAR A L'INICI</a>
            <a href="../controlador/tancar-sessio.php" class="boto">TANCAR SESSIÓ</a>
        </nav>
    </header>

    <main class="contenidor">
        <h1>PANELL D'ADMINISTRADOR</h1>

        <?php if (!empty($missatge)): ?>
            <div class="alerta-exit">
                <?= htmlspecialchars($missatge) ?>
            </div>
        <?php endif; ?>

        <!-- GESTIÓ D'USUARIS -->
        <section class="targeta seccio-admin">
            <h2>GESTIÓ D'USUARIS</h2>
            <table class="taula-admin">
                <thead>
                    <tr>
                        <th>Avatar</th>
                        <th>Usuari</th>
                        <th>Correu</th>
                        <th>Rol</th>
                        <th>Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuaris as $u): ?>
                        <tr>
                            <td>
                                <img src="../<?= htmlspecialchars($u['avatar']) ?>" alt="Avatar" class="avatar-taula">
                            </td>
                            <td><?= htmlspecialchars($u['nom_usuari']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><?= strtoupper($u['rol']) ?></td>
                            <td class="accions-taula">
                                <?php if ($u['id'] !== $_SESSION['usuari_id']): ?>
                                    <form method="POST" class="form-inline">
                                        <input type="hidden" name="accio" value="canviar_rol">
                                        <input type="hidden" name="usuari_id" value="<?= $u['id'] ?>">
                                        <input type="hidden" name="nou_rol" value="<?= $u['rol'] === 'admin' ? 'usuari' : 'admin' ?>">
                                        <button type="submit" class="boto"><?= $u['rol'] === 'admin' ? 'Fer Usuari' : 'Fer Admin' ?></button>
                                    </form>
                                    <form method="POST" onsubmit="return confirm('Segur que vols eliminar aquest usuari? Els seus partits quedaran pendents de reassignar.');" class="form-inline">
                                        <input type="hidden" name="accio" value="eliminar_usuari">
                                        <input type="hidden" name="usuari_id" value="<?= $u['id'] ?>">
                                        <button type="submit" class="boto boto-perill">Eliminar</button>
                                    </form>
                                <?php else: ?>
                                    <span>(Tu)</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <!-- PARTITS SENSE AUTOR (PENDENTS DE REASSIGNAR) -->
        <section class="targeta seccio-admin">
            <h2>PARTITS SENSE AUTOR (PENDENTS DE REASSIGNAR)</h2>
            <?php if (empty($partitsSenseAutor)): ?>
                <p>No hi ha cap partit sense autor actualment.</p>
            <?php else: ?>
                <table class="taula-admin">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Títol</th>
                            <th>Resultat</th>
                            <th>Assignar a un usuari</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($partitsSenseAutor as $p): ?>
                            <tr>
                                <td><?= htmlspecialchars($p['id']) ?></td>
                                <td><?= strip_tags($p['titol']) ?></td>
                                <td><strong><?= htmlspecialchars($p['resultat']) ?></strong></td>
                                <td class="accions-taula">
                                    <form action="admin.php" method="POST" class="form-inline">
                                        <input type="hidden" name="accio" value="reassignar_partit">
                                        <input type="hidden" name="partit_id" value="<?= $p['id'] ?>">
                                        <select name="nou_usuari_id" required>
                                            <option value="">-- Tria un usuari --</option>
                                            <?php foreach ($usuaris as $u): ?>
                                                <option value="<?= $u['id'] ?>">
                                                    <?= htmlspecialchars($u['nom_usuari']) ?> (<?= htmlspecialchars($u['email']) ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="boto">Assignar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>

        <!-- FORMULARI PER AFEGIR O EDITAR PARTIT -->
        <section id="form-partit" class="targeta seccio-admin">
            <h2><?= $partitAEditar ? 'EDITAR PARTIT #' . $partitAEditar['id'] : 'AFEGIR NOU PARTIT (MILLORS PARTITS)' ?></h2>
            <form action="admin.php" method="POST" class="form-partit-admin">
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
                <input type="text" name="alt1" placeholder="Alt escut 1 (ex: Escut Equip resum nº (numero del partit))" 
                       value="<?= htmlspecialchars($partitAEditar['alt1'] ?? '') ?>" required>
                <input type="text" name="escut2" placeholder="Ruta escut 2 (ex: ../img/Escuts/Inglaterra/escut-arsenal.webp)" 
                       value="<?= htmlspecialchars($partitAEditar['escut2'] ?? '') ?>" required>
                <input type="text" name="alt2" placeholder="Alt escut 2 (ex: Escut Equip resum nº (numero del partit))" 
                       value="<?= htmlspecialchars($partitAEditar['alt2'] ?? '') ?>" required>

                <div class="accions-form-admin">
                    <button type="submit" class="boto"><?= $partitAEditar ? 'Desar Canvis' : 'Afegir Partit' ?></button>
                    <?php if ($partitAEditar): ?>
                        <a href="admin.php" class="boto boto-secundari">Cancel·lar</a>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        <!-- LLISTAT DE PARTITS PER EDITAR O ELIMINAR -->
        <section class="targeta">
            <h2>PARTITS REGISTRATS</h2>
            <ul class="llista-partits-admin">
                <?php foreach ($partits as $p): ?>
                    <li class="item-partit-admin">
                        <span><?= strip_tags($p['titol']) ?> — <strong><?= htmlspecialchars($p['resultat']) ?></strong></span>
                        <div class="accions-taula">
                            <a href="admin.php?editar_partit=<?= $p['id'] ?>#form-partit" class="boto">Editar</a>
                            <form action="admin.php" method="POST" onsubmit="return confirm('Eliminar aquest partit?');" class="form-inline">
                                <input type="hidden" name="accio" value="eliminar_partit">
                                <input type="hidden" name="partit_id" value="<?= $p['id'] ?>">
                                <button type="submit" class="boto boto-perill">Eliminar</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>
</body>
</html>