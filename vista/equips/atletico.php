<!-- Oriol Fret -->
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Informació futbol actualitat">
    <title>ATLETICO DE MADRID</title>
    <link rel="stylesheet" href="../../css/output2.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Oswald:wght@600;700&display=swap"
        rel="stylesheet">
</head>

<body>
    <a href="#contingut-principal" class="saltar-contingut">Saltar al contingut principal</a>
    <!-- CAPÇALERA -->
    <header class="capcalera">
        <a href="../../index.php">
            <img src="../../img/logo.webp" alt="Informació Futbol Actual - Inici" class="logo">
        </a>
        <nav class="navegacio" aria-label="Navegació principal">
            <ul>
                <li><a href="../../index.php">Inici</a></li>
                <li class="separador" aria-hidden="true">|</li>
                <li><a href="../millorsPartits.php">Millors Partits 25-26</a></li>
                <li class="separador" aria-hidden="true">|</li>
                <li><a href="../records.php">Records</a></li>
                <li class="separador" aria-hidden="true">|</li>
                <li class="menu-equips">
                    <button type="button" class="desplegable" aria-expanded="false">EQUIPS ▾</button>
                    <ul class="submenu">
                        <li><a href="barça.php">Barça</a></li>
                        <li><a href="madrid.php">Madrid</a></li>
                        <li><a href="#">Atletico</a></li>
                        <li><a href="manCity.php">Man City</a></li>
                        <li><a href="arsenal.php">Arsenal</a></li>
                        <li><a href="liverpool.php">Liverpool</a></li>
                        <li><a href="bayern.php">Bayern</a></li>
                        <li><a href="psg.php">PSG</a></li>
                    </ul>
                </li>
            </ul>
        </nav>

        <form role="search" class="cerca">
            <input type="search" class="cerca-input" aria-label="Cercar jugadors o equips">
            <button type="submit" class="boto-cerca" aria-label="Cercar">🔎︎</button>
        </form>

        <!-- BOTONS D'USUARI, PERFIL I ADMIN -->
        <nav class="usuari usuari-nav" aria-label="Accés d'usuari">
            <?php if (isset($_SESSION['usuari_id'])): ?>
                <a href="../../controlador/perfil.php" title="Editar perfil" class="enllac-avatar">
                    <img src="../../<?php echo htmlspecialchars($_SESSION['usuari_avatar'] ?? 'img/avatars/default.webp'); ?>" 
                         alt="Avatar" class="avatar-capcalera">
                </a>
                <?php if (($_SESSION['usuari_rol'] ?? '') === 'admin'): ?>
                    <a href="../../controlador/admin.php" class="boto">ADMIN</a>
                <?php endif; ?>
                <a href="../../controlador/tancar-sessio.php" class="boto">TANCAR SESSIÓ</a>
            <?php else: ?>
                <a href="../../controlador/register.php" class="boto">REGISTRAT</a>
                <a href="../../controlador/login.php" class="boto">INICIAR SESSIÓ</a>
            <?php endif; ?>
        </nav>

    </header>

    <main id="contingut-principal" class="contenidor"></main>

    <h1>ATLETICO DE MADRID</h1>

    <main class="contenidor">

        <section class="fila" aria-label="Informació Atletico de Madrid">
            <section class="targeta">
                <img class="img-escut" src="../../img/Escuts/España/escut-atletico.webp" alt="Millors Equips - Escut Atletico de Madrid">
            </section>
        </section>

    </main>

    <footer class="peu-pagina">
        <nav class="peu-navegacio" aria-label="Navegació del peu de pàgina">
            <a href="../../index.php">Inici</a>
            <span aria-hidden="true">|</span>
            <?php if (isset($_SESSION['usuari_id'])): ?>
                <a href="../../controlador/perfil.php">El meu perfil</a>
                <span aria-hidden="true">|</span>
                <a href="../../controlador/tancar-sessio.php">Tancar sessió</a>
            <?php else: ?>
                <a href="../../controlador/login.php">Iniciar sessió</a>
                <span aria-hidden="true">|</span>
                <a href="../../controlador/register.php">Registra't</a>
            <?php endif; ?>
        </nav>
        <p>&copy; 2026 Informació Futbol Actual - Oriol Fret</p>
    </footer>
    
</body>

</html>