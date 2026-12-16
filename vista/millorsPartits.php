<!-- Oriol Fret -->
<?php
session_start();
require_once "../model/model.php";

// Validar quantitat de partits per pàgina (5, 10, 15 o 20)
$opcionsLimit = [5, 10, 15, 20];
$partitsPerPagina = (isset($_GET['limit']) && in_array((int)$_GET['limit'], $opcionsLimit)) ? (int)$_GET['limit'] : 5;

$opcionsOrdre = ['recent', 'antic', 'gols_desc', 'gols_asc'];
$ordre = (isset($_GET['ordre']) && in_array($_GET['ordre'], $opcionsOrdre)) ? $_GET['ordre'] : 'recent';

// Recollim el terme de cerca si existeix
$cerca = trim($_GET['cerca'] ?? '');
$searchQuery = !empty($cerca) ? '&cerca=' . urlencode($cerca) : '';

// Guardem la cerca a la BDD només quan s'envia una cerca nova (no al paginar, reordenar o canviar límit)
if (!empty($cerca) && !isset($_GET['pagina']) && !isset($_GET['ordre']) && !isset($_GET['limit'])) {
    $usuariId = $_SESSION['usuari_id'] ?? null;
    guardarCerca($cerca, $usuariId);
}

$totalPartits = obtenirTotalPartits($cerca);
$totalPagines = max(1, ceil($totalPartits / $partitsPerPagina));

$paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($paginaActual < 1) {
    $paginaActual = 1;
} elseif ($paginaActual > $totalPagines) {
    $paginaActual = $totalPagines;
}

$partits = obtenirPartitsPerPagina($paginaActual, $partitsPerPagina, $ordre, $cerca);

$inici = ($paginaActual - 1) * $partitsPerPagina;
?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Informació futbol actualitat">
    <title>Millors Partits 25-26</title>
    <link rel="stylesheet" href="../css/output2.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Oswald:wght@600;700&display=swap"
        rel="stylesheet">
</head>

<body>
    <a href="#contingut-principal" class="saltar-contingut">Saltar al contingut principal</a>
    <!-- CAPÇALERA -->
    <header class="capcalera">
        <a href="../index.php">
            <img src="../img/logo.webp" alt="Informació Futbol Actual - Inici" class="logo">
        </a>
        <nav class="navegacio" aria-label="Navegació principal">
            <ul>
                <li><a href="../index.php">Inici</a></li>
                <li class="separador" aria-hidden="true">|</li>
                <li><a href="#" class="pagina-actual">Millors Partits 25-26</a></li>
                <li class="separador" aria-hidden="true">|</li>
                <li><a href="records.php">Records</a></li>
                <li class="separador" aria-hidden="true">|</li>
                <li class="menu-equips">
                    <button type="button" class="desplegable" aria-expanded="false">EQUIPS ▾</button>
                    <ul class="submenu">
                        <li><a href="equips/barça.php">Barça</a></li>
                        <li><a href="equips/madrid.php">Madrid</a></li>
                        <li><a href="equips/atletico.php">Atletico</a></li>
                        <li><a href="equips/manCity.php">Man City</a></li>
                        <li><a href="equips/arsenal.php">Arsenal</a></li>
                        <li><a href="equips/liverpool.php">Liverpool</a></li>
                        <li><a href="equips/bayern.php">Bayern</a></li>
                        <li><a href="equips/psg.php">PSG</a></li>
                    </ul>
                </li>
            </ul>
        </nav>

        <!-- BARRA DE CERCA -->
        <form role="search" action="millorsPartits.php" method="GET" class="cerca">
            <input type="hidden" name="ordre" value="<?php echo htmlspecialchars($ordre); ?>">
            <input type="hidden" name="limit" value="<?php echo $partitsPerPagina; ?>">
            <input 
                type="search" 
                name="cerca" 
                class="cerca-input" 
                placeholder="Cercar partit o equip..." 
                value="<?php echo htmlspecialchars($cerca); ?>" 
                aria-label="Cercar jugadors o equips"
                onsearch="if(this.value === '') this.form.submit();"
            >
            <button type="submit" class="boto-cerca" aria-label="Cercar">🔎︎</button>
        </form>

        <!-- BOTONS D'USUARI, PERFIL I ADMIN -->
        <nav class="usuari usuari-nav" aria-label="Accés d'usuari">
            <?php if (isset($_SESSION['usuari_id'])): ?>
                <a href="../controlador/perfil.php" title="Editar perfil" class="enllac-avatar">
                    <img src="../<?php echo htmlspecialchars($_SESSION['usuari_avatar'] ?? 'img/avatars/default.webp'); ?>" 
                         alt="Avatar" class="avatar-capcalera">
                </a>
                <?php if (($_SESSION['usuari_rol'] ?? '') === 'admin'): ?>
                    <a href="../controlador/admin.php" class="boto">ADMIN</a>
                <?php endif; ?>
                <a href="../controlador/tancar-sessio.php" class="boto">TANCAR SESSIÓ</a>
            <?php else: ?>
                <a href="../controlador/register.php" class="boto">REGISTRAT</a>
                <a href="../controlador/login.php" class="boto">INICIAR SESSIÓ</a>
            <?php endif; ?>
        </nav>

    </header>

    <main id="contingut-principal" class="contenidor">

        <h1>MILLORS PARTITS 25-26</h1>

        <form method="GET" action="millorsPartits.php" class="form-ordenacio">
            <input type="hidden" name="limit" value="<?php echo $partitsPerPagina; ?>">
            <?php if (!empty($cerca)): ?>
                <input type="hidden" name="cerca" value="<?php echo htmlspecialchars($cerca); ?>">
            <?php endif; ?>
            <label for="ordre">Ordenar per:</label>
            <select name="ordre" id="ordre" onchange="this.form.submit()">
                <option value="recent" <?php echo ($ordre === 'recent') ? 'selected' : ''; ?>>Més recents</option>
                <option value="antic" <?php echo ($ordre === 'antic') ? 'selected' : ''; ?>>Més antics</option>
                <option value="gols_desc" <?php echo ($ordre === 'gols_desc') ? 'selected' : ''; ?>>Més gols totals</option>
                <option value="gols_asc" <?php echo ($ordre === 'gols_asc') ? 'selected' : ''; ?>>Menys gols totals</option>
            </select>
        </form>

        <?php if (!empty($partits)): ?>
            <?php foreach ($partits as $index => $partit): ?>
                <section class="fila" aria-label="Resum partit <?php echo $inici + $index + 1; ?>">
                    <section class="targeta partit-contenidor">

                        <div class="columna-marcador">
                            <h2 class="titol-partit"><?php echo $partit['titol']; ?></h2>

                            <div class="marcador-bloc">
                                <div class="equip-resum">
                                    <img class="img-escut-resum" src="<?php echo htmlspecialchars($partit['escut1']); ?>"
                                        alt="<?php echo htmlspecialchars($partit['alt1']); ?>">
                                </div>

                                <div class="resultat-centre">
                                    <span class="resultat"><?php echo htmlspecialchars($partit['resultat']); ?></span>
                                    <?php if (!empty($partit['data_partit'])): ?>
                                    <span class="data-partit"><?php echo date('d/m/Y', strtotime($partit['data_partit'])); ?></span>
                                    <?php endif; ?>
                                </div>

                                <div class="equip-resum">
                                    <img class="img-escut-resum" src="<?php echo htmlspecialchars($partit['escut2']); ?>"
                                        alt="<?php echo htmlspecialchars($partit['alt2']); ?>">
                                </div>
                            </div>
                        </div>

                        <div class="video-resum">
                            <p>Espai reservat per al vídeo resum del partit</p>
                        </div>

                    </section>
                </section>
            <?php endforeach; ?>
        <?php else: ?>
            <?php if (!empty($cerca)): ?>
                <p>No s'han trobat partits per a "<strong><?php echo htmlspecialchars($cerca); ?></strong>".</p>
            <?php else: ?>
                <p>Encara no hi ha partits registrats.</p>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Paginació amb botons 'Anterior', 'Següent' i selector de quantitat -->
        <div class="paginacio">
            
            <!-- Botó Anterior -->
            <?php if ($paginaActual > 1): ?>
                <a href="millorsPartits.php?pagina=<?php echo $paginaActual - 1; ?>&ordre=<?php echo urlencode($ordre); ?>&limit=<?php echo $partitsPerPagina . $searchQuery; ?>">&laquo; Anterior</a>
            <?php else: ?>
                <span class="desactivat">&laquo; Anterior</span>
            <?php endif; ?>

            <!-- Indicador de pàgina actual -->
            <span class="pagina-info">Pàgina <?php echo $paginaActual; ?> de <?php echo $totalPagines; ?></span>

            <!-- Botó Següent -->
            <?php if ($paginaActual < $totalPagines): ?>
                <a href="millorsPartits.php?pagina=<?php echo $paginaActual + 1; ?>&ordre=<?php echo urlencode($ordre); ?>&limit=<?php echo $partitsPerPagina . $searchQuery; ?>">Següent &raquo;</a>
            <?php else: ?>
                <span class="desactivat">Següent &raquo;</span>
            <?php endif; ?>

            <!-- Selector de partits per pàgina -->
            <form method="GET" action="millorsPartits.php" class="form-limit">
                <input type="hidden" name="ordre" value="<?php echo htmlspecialchars($ordre); ?>">
                <?php if (!empty($cerca)): ?>
                    <input type="hidden" name="cerca" value="<?php echo htmlspecialchars($cerca); ?>">
                <?php endif; ?>
                <label for="limit">Mostrar:</label>
                <select name="limit" id="limit" onchange="this.form.submit()">
                    <?php foreach ($opcionsLimit as $num): ?>
                        <option value="<?php echo $num; ?>" <?php echo ($partitsPerPagina === $num) ? 'selected' : ''; ?>>
                            <?php echo $num; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="peu-pagina">
        <nav class="peu-navegacio" aria-label="Navegació del peu de pàgina">
            <a href="../index.php">Inici</a>
            <span aria-hidden="true">|</span>
            <?php if (isset($_SESSION['usuari_id'])): ?>
                <a href="../controlador/perfil.php">El meu perfil</a>
                <span aria-hidden="true">|</span>
                <a href="../controlador/tancar-sessio.php">Tancar sessió</a>
            <?php else: ?>
                <a href="../controlador/login.php">Iniciar sessió</a>
                <span aria-hidden="true">|</span>
                <a href="../controlador/register.php">Registra't</a>
            <?php endif; ?>
        </nav>
        <p>&copy; 2026 Informació Futbol Actual - Oriol Fret</p>
    </footer>

</body>

</html>