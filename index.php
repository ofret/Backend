<!-- Oriol Fret -->
<?php
session_start();
require_once "model/model.php";

// Autologin si no hi ha sessió oberta però existeix la cookie 'remember_me'
if (!isset($_SESSION['usuari_id']) && isset($_COOKIE['remember_me'])) {
    $usuariCookie = obtenirUsuariPerRememberToken($_COOKIE['remember_me']);
    if ($usuariCookie) {
        $_SESSION['usuari_id'] = $usuariCookie['id'];
        $_SESSION['usuari_nom'] = $usuariCookie['nom_usuari'];
        $_SESSION['usuari_avatar'] = $usuariCookie['avatar'] ?? 'img/avatars/default.webp';
        $_SESSION['usuari_rol'] = $usuariCookie['rol'] ?? 'usuari';
        $_SESSION['ultim_acces'] = time();
    } else {
        setcookie('remember_me', '', time() - 3600, '/');
    }
}
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Informació futbol actualitat">
    <title>Pagina Principal</title>
    <link rel="stylesheet" href="css/output2.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Oswald:wght@600;700&display=swap"
        rel="stylesheet">
</head>

<body>
    <a href="#contingut-principal" class="saltar-contingut">Saltar al contingut principal</a>
    <!-- CAPÇALERA -->
    <header class="capcalera">
        <a href="index.php">
            <img src="img/logo.webp" alt="Informació Futbol Actual - Inici" class="logo">
        </a>
        <nav class="navegacio" aria-label="Navegació principal">
            <ul>
                <li><a href="#" class="pagina-actual">Inici</a></li>
                <li class="separador" aria-hidden="true">|</li>
                <li><a href="vista/millorsPartits.php">Millors Partits 25-26</a></li>
                <li class="separador" aria-hidden="true">|</li>
                <li><a href="vista/records.php">Records</a></li>
                <li class="separador" aria-hidden="true">|</li>
                <li class="menu-equips">
                    <button type="button" class="desplegable" aria-expanded="false">EQUIPS ▾</button>
                    <ul class="submenu">
                        <li><a href="vista/equips/barça.php">Barça</a></li>
                        <li><a href="vista/equips/madrid.php">Madrid</a></li>
                        <li><a href="vista/equips/atletico.php">Atletico</a></li>
                        <li><a href="vista/equips/manCity.php">Man City</a></li>
                        <li><a href="vista/equips/arsenal.php">Arsenal</a></li>
                        <li><a href="vista/equips/liverpool.php">Liverpool</a></li>
                        <li><a href="vista/equips/bayern.php">Bayern</a></li>
                        <li><a href="vista/equips/psg.php">PSG</a></li>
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
                <a href="controlador/perfil.php" title="Editar perfil" class="enllac-avatar">
                    <img src="<?php echo htmlspecialchars($_SESSION['usuari_avatar'] ?? 'img/avatars/default.webp'); ?>" 
                         alt="Avatar" class="avatar-capcalera">
                </a>
                <a href="controlador/gestio-partits.php" class="boto">GESTIÓ PARTITS</a>
                <?php if (($_SESSION['usuari_rol'] ?? '') === 'admin'): ?>
                    <a href="controlador/admin.php" class="boto">ADMIN</a>
                <?php endif; ?>
                <a href="controlador/tancar-sessio.php" class="boto">TANCAR SESSIÓ</a>
            <?php else: ?>
                <a href="controlador/register.php" class="boto">REGISTRAT</a>
                <a href="controlador/login.php" class="boto">INICIAR SESSIÓ</a>
            <?php endif; ?>
        </nav>

    </header>

    <main id="contingut-principal" class="contenidor"></main>

    <?php if (isset($_SESSION['usuari_id'])): ?>
        <h1>HOLA <span class="nom-benvinguda"><?php echo htmlspecialchars($_SESSION['usuari_nom']); ?></span> ⚽</h1>
    <?php endif; ?> 
    <h1>INFORMACIÓ FUTBOL ACTUAL</h1>

    <main class="contenidor">

        <section class="fila" aria-label="Estadístiques destacades">

            <!-- MÀXIMS GOLEJADORS 2025-2026 -->
            <section class="targeta">
                <h2>MÀXIMS GOLEJADORS 25-26</h2>
                <figure class="targeta-cos">
                    <img class="img-jugador" src="img/Jugadors/HarryKane.webp" alt="Foto Max Golejador" tabindex="0">

                    <ol class="llista">
                        <li class="element top-1">
                            <span class="num">1</span>
                            <img src="img/Escuts/Resta/escut-bayern.webp" alt="escut golejador 1">
                            <span class="nom">HARRY KANE</span>
                            <span class="dada">73 GOLS</span>
                        </li>
                        <li class="element top-2">
                            <span class="num">2</span>
                            <img src="img/Escuts/España/escut-madrid.webp" alt="escut golejador 2">
                            <span class="nom">KYLIAN MBAPPÉ</span>
                            <span class="dada">66 GOLS</span>
                        </li>
                        <li class="element top-3">
                            <span class="num">3</span>
                            <img src="img/Escuts/Inglaterra/escut-manCity.webp" alt="escut golejador 3">
                            <span class="nom">ERLING HAALAND</span>
                            <span class="dada">58 GOLS</span>
                        </li>
                        <li class="element">
                            <span class="num">4</span>
                            <img src="img/Escuts/Resta/escut-alNassr.webp" alt="escut golejador 4">
                            <span class="nom">CRISTIANO RONALDO</span>
                            <span class="dada">53 GOLS</span>
                        </li>
                        <li class="element">
                            <span class="num">5</span>
                            <img src="img/Escuts/España/escut-barça.webp" alt="escut golejador 5">
                            <span class="nom">ROBERT LEWANDOWSKI</span>
                            <span class="dada">46 GOLS</span>
                        </li>
                    </ol>
                </figure>
            </section>

            <!-- MÀXIMS ASSISTIDORS 2025-2026 -->
            <section class="targeta">
                <h2>MÀXIMS ASSISTIDORS 25-26</h2>
                <figure class="targeta-cos">
                    <img class="img-jugador" src="img/Jugadors/olise.webp" alt="Foto Max Assistidor" tabindex="0">

                    <ol class="llista">
                        <li class="element top-1">
                            <span class="num">1</span>
                            <img src="img/Escuts/Resta/escut-bayern.webp" alt="Escut assistidor 1">
                            <span class="nom">MICHAEL OLISE</span>
                            <span class="dada">33 ASSIST</span>
                        </li>
                        <li class="element top-2">
                            <span class="num">2</span>
                            <img src="img/Escuts/Inglaterra/escut-manUnited.webp" alt="Escut assistidor 2">
                            <span class="nom">BRUNO FERNANDES</span>
                            <span class="dada">23 ASSIST</span>
                        </li>
                        <li class="element top-3">
                            <span class="num">3</span>
                            <img src="img/Escuts/Resta/escut-dortmund.webp" alt="Escut assistidor 3">
                            <span class="nom">JULIAN RYERSON</span>
                            <span class="dada">22 ASSIST</span>
                        </li>
                        <li class="element">
                            <span class="num">4</span>
                            <img src="img/Escuts/Italia/escut-interMilan.webp" alt="Escut assistidor 4">
                            <span class="nom">FEDERICO DIMARCO</span>
                            <span class="dada">21 ASSIST</span>
                        </li>
                        <li class="element">
                            <span class="num">5</span>
                            <img src="img/Escuts/España/escut-barça.webp" alt="Escut assistidor 5">
                            <span class="nom">LAMINE YAMAL</span>
                            <span class="dada">20 ASSIST</span>
                        </li>
                    </ol>
                </figure>
            </section>

        </section>

        <!-- BLOC 2: NOTÍCIES -->
        <section class="targeta">
            <h2>NOTÍCIES FUTBOL ACTUAL</h2>
            <article class="noticia-cos">
                <img class="img-noticia" 
                     src="img/lamine-yamal-premi.webp" 
                     alt="Lamine Yamal amb el premi a millor jugador de LaLiga 2025-2026" tabindex="0">
                <hgroup class="noticia-text">
                    <h3>LAMINE YAMAL MILLOR JUGADOR DE LA LLIGA 2025-2026</h3>
                    <p>
                        <strong>Lamine Yamal</strong> ha sigut escollit com el millor jugador de LaLiga de la 
                        temporada 2025-2026 després de fer un any espectacular i ser clau en el 
                        joc del Barça. El jove davanter ha brillat amb els seus gols, assistències 
                        i jugades decisives en els partits més importants del campionat.
                    </p>
                    <p>
                        A més de Yamal, altres noms propis del futbol català també han sortit 
                        premiats aquesta temporada. El central blaugrana <strong>Pau Cubarsí</strong> s'ha endut 
                        el premi al jugador preferit de l'afició gràcies a la seva seguretat i maduresa 
                        en defensa, mentre que <strong>Hansi Flick</strong> ha estat nomenat millor entrenador de 
                        la lliga després de tornar l'equip al més alt. Per la seva banda, el 
                        porter <strong>Joan Garcia</strong> ha guanyat el Trofeu Zamora com el millor porter 
                        de tota la competició, confirmant la seva gran temporada sota pals.
                    </p>
                </hgroup>
            </article>
        </section>

        <!-- BLOC 3: CLASSIFICACIÓ LLIGUES PRINCIPALS -->
        <!-- LLIGA ESPANYOLA -->
        <section class="clasificacio" aria-label="Classificació de les lligues principals">
            <section class="targeta">
                <h2 class="banderas-titol">LALIGA 26-27
                    <img class="banderas" src="img/Banderas/españa.webp" alt="bandera-españa" tabindex="0">
                </h2>

                <section class="targeta-cos" aria-label="Classificació LaLiga">
                    <ol class="llista">
                        <li class="element top-1">
                            <span class="num">1</span>
                            <img src="img/Escuts/España/escut-barça.webp" alt="escut equip top1 ES" tabindex="0">
                            <span class="nom">FC BARCELONA</span>
                            <span class="dada">48</span>
                        </li>
                        <li class="element top-2">
                            <span class="num">2</span>
                            <img src="img/Escuts/España/escut-madrid.webp" alt="escut equip top2 ES" tabindex="0">
                            <span class="nom">REAL MADRID</span>
                            <span class="dada">40</span>
                        </li>
                        <li class="element top-3">
                            <span class="num">3</span>
                            <img src="img/Escuts/España/escut-atletico.webp" alt="escut equip top3 ES" tabindex="0">
                            <span class="nom">ATLETICO DE MADRID</span>
                            <span class="dada">35</span>
                        </li>
                        <li class="element">
                            <span class="num">4</span>
                            <img src="img/Escuts/España/escut-betis.webp" alt="escut equip top4 ES" tabindex="0">
                            <span class="nom">REAL BETIS</span>
                            <span class="dada">31</span>
                        </li>
                        <li class="element">
                            <span class="num">5</span>
                            <img src="img/Escuts/España/escut-sevilla.webp" alt="escut equip top5 ES" tabindex="0">
                            <span class="nom">SEVILLA FC</span>
                            <span class="dada">26</span>
                        </li>
                    </ol>
                </section>
            </section>

            <!-- LLIGA ANGLESA -->
            <section class="targeta">
                <h2 class="banderas-titol">PREMIER LEAGUE 26-27
                    <img class="banderas" src="img/Banderas/inglaterra.webp" alt="bandera-inglaterra" tabindex="0">
                </h2>
                <section class="targeta-cos" aria-label="Classificació Premier League">
                    <ol class="llista">
                        <li class="element top-1">
                            <span class="num">1</span>
                            <img src="img/Escuts/Inglaterra/escut-arsenal.webp" alt="escut equip top1 ING" tabindex="0">
                            <span class="nom">ARSENAL FC</span>
                            <span class="dada">34</span>
                        </li>
                        <li class="element top-2">
                            <span class="num">2</span>
                            <img src="img/Escuts/Inglaterra/escut-manCity.webp" alt="escut equip top2 ING" tabindex="0">
                            <span class="nom">MANCHESTER CITY</span>
                            <span class="dada">28</span>
                        </li>
                        <li class="element top-3">
                            <span class="num">3</span>
                            <img src="img/Escuts/Inglaterra/escut-brighton.webp" alt="escut equip top3 ING" tabindex="0">
                            <span class="nom">BRIGHTON FC</span>
                            <span class="dada">27</span>
                        </li>
                        <li class="element">
                            <span class="num">4</span>
                            <img src="img/Escuts/Inglaterra/escut-liverpool.webp" alt="escut equip top4 ING" tabindex="0">
                            <span class="nom">LIVERPOOL FC</span>
                            <span class="dada">26</span>
                        </li>
                        <li class="element">
                            <span class="num">5</span>
                            <img src="img/Escuts/Inglaterra/escut-brentford.webp" alt="escut equip top5 ING" tabindex="0">
                            <span class="nom">BRENTFORD</span>
                            <span class="dada">25</span>
                        </li>
                    </ol>
                </section>
            </section>

            <!-- LLIGA ITALIANA -->
            <section class="targeta">
                <h2 class="banderas-titol">SERIE A 26-27
                    <img class="banderas" src="img/Banderas/italia.webp" alt="bandera-italia" tabindex="0">
                </h2>
                <section class="targeta-cos" aria-label="Classificació Serie A">
                    <ol class="llista">
                        <li class="element top-1">
                            <span class="num">1</span>
                            <img src="img/Escuts/Italia/escut-lazio.webp" alt="escut equip top1 ITA" tabindex="0">
                            <span class="nom">LAZIO</span>
                            <span class="dada">39</span>
                        </li>
                        <li class="element top-2">
                            <span class="num">2</span>
                            <img src="img/Escuts/Italia/escut-interMilan.webp" alt="escut equip top2 ITA" tabindex="0">
                            <span class="nom">INTER DE MILAN</span>
                            <span class="dada">34</span>
                        </li>
                        <li class="element top-3">
                            <span class="num">3</span>
                            <img src="img/Escuts/Italia/escut-milan.webp" alt="escut equip top3 ITA" tabindex="0">
                            <span class="nom">AC MILAN</span>
                            <span class="dada">34</span>
                        </li>
                        <li class="element">
                            <span class="num">4</span>
                            <img src="img/Escuts/Italia/escut-roma.webp" alt="escut equip top4 ITA" tabindex="0">
                            <span class="nom">ROMA FC</span>
                            <span class="dada">33</span>
                        </li>
                        <li class="element">
                            <span class="num">5</span>
                            <img src="img/Escuts/Italia/escut-como.webp" alt="escut equip top5 ITA" tabindex="0">
                            <span class="nom">CALCIO COMO</span>
                            <span class="dada">32</span>
                        </li>
                    </ol>
                </section>
            </section>
        </section>

        <!-- BLOC 4: ESCUTS -->
        <section class="targeta">
            <h2>MILLORS EQUIPS ACTUALMENT 26-27</h2>
            <ul class="escuts">
                <li><a href="vista/equips/barça.php"><img src="img/Escuts/España/escut-barça.webp"
                            alt="Veure detalls Barça"></a></li>
                <li><a href="vista/equips/madrid.php"><img src="img/Escuts/España/escut-madrid.webp" alt="Veure detalls Madrid"></a></li>
                <li><a href="vista/equips/atletico.php"><img src="img/Escuts/España/escut-atletico.webp"
                            alt="Veure detalls Atletico de Madrid"></a></li>
                <li><a href="vista/equips/manCity.php"><img src="img/Escuts/Inglaterra/escut-manCity.webp"
                            alt="Veure detalls Manchester City"></a></li>
                <li><a href="vista/equips/arsenal.php"><img src="img/Escuts/Inglaterra/escut-arsenal.webp" alt="Veure detalls Arsenal"></a></li>
                <li><a href="vista/equips/liverpool.php"><img src="img/Escuts/Inglaterra/escut-liverpool.webp" alt="Veure detalls Liverpool"></a>
                </li>
                <li><a href="vista/equips/bayern.php"><img src="img/Escuts/Resta/escut-bayern.webp" alt="Veure detalls Bayern Munic"></a>
                </li>
                <li><a href="vista/equips/psg.php"><img src="img/Escuts/Resta/escut-psg.webp" alt="Veure detalls PSG"></a></li>
            </ul>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="peu-pagina">
        <nav class="peu-navegacio" aria-label="Navegació del peu de pàgina">
            <a href="index.php">Inici</a>
            <span aria-hidden="true">|</span>
            <?php if (isset($_SESSION['usuari_id'])): ?>
                <a href="controlador/perfil.php">El meu perfil</a>
                <span aria-hidden="true">|</span>
                <a href="controlador/tancar-sessio.php">Tancar sessió</a>
            <?php else: ?>
                <a href="controlador/login.php">Iniciar sessió</a>
                <span aria-hidden="true">|</span>
                <a href="controlador/register.php">Registra't</a>
            <?php endif; ?>
        </nav>
        <p>&copy; 2026 Informació Futbol Actual - Oriol Fret</p>
    </footer>

</body>

</html>