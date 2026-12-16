<!-- Oriol Fret -->
<?php

// Funció per connectar-se a la base de dades utilitzant un try catch
function connectar() {
    try {
        $connexio = new PDO('mysql:host=localhost;dbname=futbol_actual;charset=utf8', 'root', '');
        $connexio->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $connexio;
    } catch (PDOException $e) {
        die("Error de connexió: " . $e->getMessage());
    }
}

// Comprova si un correu ja existeix a la taula 'usuaris'
function existeixUsuari($correu) {
    $connexio = connectar();
    $statement = $connexio->prepare("SELECT id FROM usuaris WHERE email = :email LIMIT 1");
    $statement->execute([':email' => $correu]);
    return $statement->fetch() !== false;
}

// Comprova si un nom d'usuari ja existeix a la taula 'usuaris'
function existeixNomUsuari($nom) {
    $connexio = connectar();
    $statement = $connexio->prepare("SELECT id FROM usuaris WHERE nom_usuari = :nom_usuari LIMIT 1");
    $statement->execute([':nom_usuari' => $nom]);
    return $statement->fetch() !== false;
}

// Insereix un nou usuari a la base de dades
function registrarUsuari($nom, $correu, $passHash) {
    $connexio = connectar();
    $statement = $connexio->prepare("INSERT INTO usuaris (nom_usuari, email, contrasenya) VALUES (:nom_usuari, :email, :contrasenya)");
    return $statement->execute([
        ':nom_usuari' => $nom,
        ':email' => $correu,
        ':contrasenya' => $passHash
    ]);
}

// Obté les dades d'un usuari mitjançant el seu correu
function obtenirUsuariPerCorreu($correu) {
    $connexio = connectar();
    $statement = $connexio->prepare("SELECT * FROM usuaris WHERE email = :email LIMIT 1");
    $statement->execute([':email' => $correu]);
    return $statement->fetch(PDO::FETCH_ASSOC);
}

// Obté les dades d'un usuari mitjançant el seu ID
function obtenirUsuariPerId($id) {
    $connexio = connectar();
    $statement = $connexio->prepare("SELECT * FROM usuaris WHERE id = :id LIMIT 1");
    $statement->execute([':id' => $id]);
    return $statement->fetch(PDO::FETCH_ASSOC);
}

// Desa o esborra el token de "Recorda'm" a la base de dades
function actualitzarRememberToken($userId, $token) {
    $connexio = connectar();
    $statement = $connexio->prepare("UPDATE usuaris SET remember_token = :token WHERE id = :id");
    return $statement->execute([
        ':token' => $token,
        ':id' => $userId
    ]);
}

// Obté un usuari mitjançant el seu token de "Recorda'm"
function obtenirUsuariPerRememberToken($token) {
    $connexio = connectar();
    $statement = $connexio->prepare("SELECT * FROM usuaris WHERE remember_token = :token LIMIT 1");
    $statement->execute([':token' => $token]);
    return $statement->fetch(PDO::FETCH_ASSOC);
}

// Actualitza nom, correu i opcionalment l'avatar de l'usuari
function actualitzarPerfilUsuari($id, $nom, $correu, $avatar = null) {
    $connexio = connectar();
    if ($avatar !== null) {
        $statement = $connexio->prepare("UPDATE usuaris SET nom_usuari = :nom, email = :email, avatar = :avatar WHERE id = :id");
        return $statement->execute([
            ':nom'    => $nom,
            ':email'  => $correu,
            ':avatar' => $avatar,
            ':id'     => $id
        ]);
    } else {
        $statement = $connexio->prepare("UPDATE usuaris SET nom_usuari = :nom, email = :email WHERE id = :id");
        return $statement->execute([
            ':nom'   => $nom,
            ':email' => $correu,
            ':id'    => $id
        ]);
    }
}

// Restaura l'avatar de l'usuari a la imatge per defecte
function eliminarAvatarUsuari($id) {
    $connexio = connectar();
    $statement = $connexio->prepare("UPDATE usuaris SET avatar = 'img/avatars/default.webp' WHERE id = :id");
    return $statement->execute([':id' => $id]);
}

// Actualitza la contrasenya de l'usuari
function actualitzarContrasenyaUsuari($id, $passHash) {
    $connexio = connectar();
    $statement = $connexio->prepare("UPDATE usuaris SET contrasenya = :pass WHERE id = :id");
    return $statement->execute([
        ':pass' => $passHash,
        ':id'   => $id
    ]);
}

// --- FUNCIONS PER A L'ADMINISTRADOR ---

// Obté tots els usuaris registrats
function obtenirTotsElsUsuaris() {
    $connexio = connectar();
    $statement = $connexio->prepare("SELECT id, nom_usuari, email, rol, avatar FROM usuaris ORDER BY id ASC");
    $statement->execute();
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

// Canvia el rol d'un usuari ('usuari' o 'admin')
function canviarRolUsuari($id, $nouRol) {
    $connexio = connectar();
    $statement = $connexio->prepare("UPDATE usuaris SET rol = :rol WHERE id = :id");
    return $statement->execute([
        ':rol' => $nouRol,
        ':id'  => $id
    ]);
}

// Elimina un usuari per ID (els seus partits passen a usuari_id = NULL amb ON DELETE SET NULL)
function eliminarUsuari($id) {
    $connexio = connectar();
    $statement = $connexio->prepare("DELETE FROM usuaris WHERE id = :id");
    return $statement->execute([':id' => $id]);
}

// Afegeix un nou partit associant-lo a l'usuari que el crea
function afegirPartit($titol, $escut1, $alt1, $resultat, $escut2, $alt2, $usuariId = null) {
    $connexio = connectar();
    $statement = $connexio->prepare("INSERT INTO partits (titol, escut1, alt1, resultat, escut2, alt2, usuari_id) VALUES (:titol, :escut1, :alt1, :resultat, :escut2, :alt2, :usuari_id)");
    return $statement->execute([
        ':titol'     => $titol,
        ':escut1'    => $escut1,
        ':alt1'      => $alt1,
        ':resultat'  => $resultat,
        ':escut2'    => $escut2,
        ':alt2'      => $alt2,
        ':usuari_id' => $usuariId
    ]);
}

// Elimina un partit per ID
function eliminarPartit($id) {
    $connexio = connectar();
    $statement = $connexio->prepare("DELETE FROM partits WHERE id = :id");
    return $statement->execute([':id' => $id]);
}

// Obté les dades d'un sol partit per ID
function obtenirPartitPerId($id) {
    $connexio = connectar();
    $statement = $connexio->prepare("SELECT * FROM partits WHERE id = :id LIMIT 1");
    $statement->execute([':id' => $id]);
    return $statement->fetch(PDO::FETCH_ASSOC);
}

// Actualitza les dades d'un partit existent
function editarPartit($id, $titol, $escut1, $alt1, $resultat, $escut2, $alt2) {
    $connexio = connectar();
    $statement = $connexio->prepare("UPDATE partits SET titol = :titol, escut1 = :escut1, alt1 = :alt1, resultat = :resultat, escut2 = :escut2, alt2 = :alt2 WHERE id = :id");
    return $statement->execute([
        ':titol'    => $titol,
        ':escut1'   => $escut1,
        ':alt1'     => $alt1,
        ':resultat' => $resultat,
        ':escut2'   => $escut2,
        ':alt2'     => $alt2,
        ':id'       => $id
    ]);
}

// Obté els partits que s'han quedat sense autor (usuari_id IS NULL) després d'esborrar un usuari
function obtenirPartitsSenseAutor() {
    $connexio = connectar();
    $statement = $connexio->prepare("SELECT id, titol, resultat, data_partit FROM partits WHERE usuari_id IS NULL ORDER BY id DESC");
    $statement->execute();
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

// Reassigna un partit sense autor a un altre usuari actiu
function assignarAutorAPartit($partitId, $nouUsuariId) {
    $connexio = connectar();
    $statement = $connexio->prepare("UPDATE partits SET usuari_id = :uid WHERE id = :pid");
    return $statement->execute([
        ':uid' => $nouUsuariId,
        ':pid' => $partitId
    ]);
}

// --- CERQUES I PARTITS ---

// Desa cada cerca realitzada a la base de dades
function guardarCerca($cerca, $usuariId = null) {
    $connexio = connectar();
    $statement = $connexio->prepare("INSERT INTO cerques (terme_cerca, usuari_id) VALUES (:terme, :usuari_id)");
    return $statement->execute([
        ':terme'     => $cerca,
        ':usuari_id' => $usuariId
    ]);
}

// Compta el total de partits a la base de dades (filtrant per cerca si n'hi ha)
function obtenirTotalPartits($cerca = '') {
    $connexio = connectar();
    if (!empty($cerca)) {
        $statement = $connexio->prepare("SELECT COUNT(*) as total FROM partits WHERE titol LIKE :cerca OR alt1 LIKE :cerca OR alt2 LIKE :cerca");
        $statement->bindValue(':cerca', '%' . $cerca . '%', PDO::PARAM_STR);
    } else {
        $statement = $connexio->prepare("SELECT COUNT(*) as total FROM partits");
    }
    $statement->execute();
    $resultat = $statement->fetch(PDO::FETCH_ASSOC);
    return (int)$resultat['total'];
}

// Obté només els partits de la pàgina actual amb LIMIT, OFFSET, ordre i cerca
function obtenirPartitsPerPagina($paginaActual, $partitsPerPagina = 5, $ordre = 'recent', $cerca = '') {
    $connexio = connectar();
    $inici = ($paginaActual - 1) * $partitsPerPagina;

    $golsTotalsSQL = "(CAST(SUBSTRING_INDEX(resultat, '-', 1) AS UNSIGNED) + CAST(SUBSTRING_INDEX(resultat, '-', -1) AS UNSIGNED))";

    $orderBy = match($ordre) {
        'antic'     => 'data_partit ASC, id ASC',
        'gols_desc' => "$golsTotalsSQL DESC, id DESC",
        'gols_asc'  => "$golsTotalsSQL ASC, id ASC",
        default     => 'data_partit DESC, id DESC',
    };

    if (!empty($cerca)) {
        $statement = $connexio->prepare("SELECT * FROM partits WHERE titol LIKE :cerca OR alt1 LIKE :cerca OR alt2 LIKE :cerca ORDER BY $orderBy LIMIT :inici, :limit");
        $statement->bindValue(':cerca', '%' . $cerca . '%', PDO::PARAM_STR);
    } else {
        $statement = $connexio->prepare("SELECT * FROM partits ORDER BY $orderBy LIMIT :inici, :limit");
    }

    $statement->bindValue(':inici', (int)$inici, PDO::PARAM_INT);
    $statement->bindValue(':limit', (int)$partitsPerPagina, PDO::PARAM_INT);
    $statement->execute();

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

// Cerca un usuari per github_id o per email
function obtenirUsuariPerGithubOEmail($githubId, $email) {
    $connexio = connectar();
    $stmt = $connexio->prepare("SELECT * FROM usuaris WHERE github_id = :gid OR email = :email LIMIT 1");
    $stmt->execute([':gid' => $githubId, ':email' => $email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Registra un nou usuari provinent de GitHub
function registrarUsuariGithub($nom, $email, $githubId) {
    $connexio = connectar();
    $stmt = $connexio->prepare("INSERT INTO usuaris (nom_usuari, email, github_id) VALUES (:nom, :email, :gid)");
    return $stmt->execute([':nom' => $nom, ':email' => $email, ':gid' => $githubId]);
}

// --- FUNCIONS PER A LA GESTIÓ DE PARTITS DE L'USUARI ---

// Obté només els partits creats per un usuari concret
function obtenirPartitsPerUsuari($usuariId) {
    $connexio = connectar();
    $statement = $connexio->prepare("SELECT * FROM partits WHERE usuari_id = :usuari_id ORDER BY data_partit DESC, id DESC");
    $statement->execute([':usuari_id' => $usuariId]);
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

// Edita un partit només si pertany a l'usuari que fa la petició
function editarPartitUsuari($id, $usuariId, $titol, $escut1, $alt1, $resultat, $escut2, $alt2) {
    $connexio = connectar();
    $statement = $connexio->prepare("UPDATE partits SET titol = :titol, escut1 = :escut1, alt1 = :alt1, resultat = :resultat, escut2 = :escut2, alt2 = :alt2 WHERE id = :id AND usuari_id = :usuari_id");
    return $statement->execute([
        ':titol'     => $titol,
        ':escut1'    => $escut1,
        ':alt1'      => $alt1,
        ':resultat'  => $resultat,
        ':escut2'    => $escut2,
        ':alt2'      => $alt2,
        ':id'        => $id,
        ':usuari_id' => $usuariId
    ]);
}

// Elimina un partit només si pertany a l'usuari que fa la petició
function eliminarPartitUsuari($id, $usuariId) {
    $connexio = connectar();
    $statement = $connexio->prepare("DELETE FROM partits WHERE id = :id AND usuari_id = :usuari_id");
    return $statement->execute([
        ':id'        => $id,
        ':usuari_id' => $usuariId
    ]);
}

?>