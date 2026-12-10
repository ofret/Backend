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

        <form role="search" class="cerca">
            <input type="search" class="cerca-input" aria-label="Cercar jugadors o equips">
            <button type="submit" class="boto-cerca" aria-label="Cercar">🔎︎</button>
        </form>

        <!-- BOTONS DE LOGIN I REGISTRE -->
        <nav class="usuari" aria-label="Accés d'usuari">
            <a href="../controlador/register.php" class="boto">REGISTRAT</a>
            <a href="../controlador/login.php" class="boto">INICIAR SESSIÓ</a>
        </nav>

    </header>

    <main id="contingut-principal" class="contenidor">

        <h1>MILLORS PARTITS 25-26</h1>

        <section class="fila" aria-label="Resum partit 1">
            <section class="targeta partit-contenidor">

                <div class="columna-marcador">
                    <h2 class="titol-partit">SEMIFINALS - CHAMPIONS LEAGUE<br><br>PSG vs BAYERN MUNICH</h2>

                    <div class="marcador-bloc">
                        <div class="equip-resum">
                            <img class="img-escut-resum" src="../img/Escuts/Resta/escut-psg.webp"
                                alt="Escut PSG resum 1">
                        </div>

                        <div class="resultat-centre">
                            <span class="resultat">5 - 4</span>
                        </div>

                        <div class="equip-resum">
                            <img class="img-escut-resum" src="../img/Escuts/Resta/escut-bayern.webp"
                                alt="Escut Bayern resum 1">
                        </div>
                    </div>
                </div>

                <div class="video-resum">
                    <p>Espai reservat per al vídeo resum del partit</p>
                </div>

            </section>
        </section>

        <section class="fila" aria-label="Resum partit 2">
            <section class="targeta partit-contenidor">

                <div class="columna-marcador">
                    <h2 class="titol-partit">QUARTS DE FINAL - CHAMPIONS LEAGUE<br><br>BAYERN MUNICH vs REAL MADRID</h2>

                    <div class="marcador-bloc">
                        <div class="equip-resum">
                            <img class="img-escut-resum" src="../img/Escuts/Resta/escut-bayern.webp"
                                alt="Escut Bayern resum 2">
                        </div>

                        <div class="resultat-centre">
                            <span class="resultat">4 - 3</span>
                        </div>

                        <div class="equip-resum">
                            <img class="img-escut-resum" src="../img/Escuts/España/escut-madrid.webp"
                                alt="Escut Madrid resum 2">
                        </div>
                    </div>
                </div>

                <div class="video-resum">
                    <p>Espai reservat per al vídeo resum del partit</p>
                </div>

            </section>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="peu-pagina">
        <nav class="peu-navegacio" aria-label="Navegació del peu de pàgina">
            <a href="../index.php">Inici</a>
            <span aria-hidden="true">|</span>
            <?php if (isset($_SESSION['usuari_id'])): ?>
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