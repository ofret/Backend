<!-- Oriol Fret -->
<?php
session_start();
require_once "../model/model.php";

if (!isset($_SESSION['usuari_id'])) {
    header('Location: login.php');
    exit();
}

$usuari = obtenirUsuariPerId($_SESSION['usuari_id']);
$errors = [];
$exit = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom_usuari'] ?? '');
    $correu = trim($_POST['email'] ?? '');
    $passActual = $_POST['pass_actual'] ?? '';
    $passNova = $_POST['pass_nova'] ?? '';
    $passConfirm = $_POST['pass_confirm'] ?? '';

    if (empty($nom) || empty($correu)) {
        $errors[] = "El nom d'usuari i el correu són obligatoris.";
    } elseif (!filter_var($correu, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "El format del correu no és vàlid.";
    }

    if ($nom !== $usuari['nom_usuari'] && existeixNomUsuari($nom)) {
        $errors[] = "Aquest nom d'usuari ja està en ús.";
    }
    if ($correu !== $usuari['email'] && existeixUsuari($correu)) {
        $errors[] = "Aquest correu ja està registrat.";
    }

    // Pujada d'avatar
    $rutaAvatar = null;
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $tipusPermesos = ['image/jpeg', 'image/png', 'image/webp'];
        $tipusFitxer = mime_content_type($_FILES['avatar']['tmp_name']);

        if (!in_array($tipusFitxer, $tipusPermesos)) {
            $errors[] = "Només es permeten imatges JPG, PNG o WEBP.";
        } elseif ($_FILES['avatar']['size'] > 2 * 1024 * 1024) {
            $errors[] = "La imatge no pot superar els 2 MB.";
        } else {
            $directori = "../img/avatars/";
            if (!is_dir($directori)) {
                mkdir($directori, 0755, true);
            }
            $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
            $nomFitxer = "avatar_" . $usuari['id'] . "_" . time() . "." . $ext;
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $directori . $nomFitxer)) {
                $rutaAvatar = "img/avatars/" . $nomFitxer;
            } else {
                $errors[] = "Error en pujar la imatge al servidor.";
            }
        }
    }

    // Canvi de contrasenya (opcional)
    if (!empty($passNova) || !empty($passConfirm) || !empty($passActual)) {
        if (!password_verify($passActual, $usuari['contrasenya'])) {
            $errors[] = "La contrasenya actual no és correcta.";
        } elseif (strlen($passNova) < 6) {
            $errors[] = "La nova contrasenya ha de tenir almenys 6 caràcters.";
        } elseif ($passNova !== $passConfirm) {
            $errors[] = "Les noves contrasenyes no coincideixen.";
        }
    }

    if (empty($errors)) {
        actualitzarPerfilUsuari($usuari['id'], $nom, $correu, $rutaAvatar);
        $_SESSION['usuari_nom'] = $nom;
        if ($rutaAvatar !== null) {
            $_SESSION['usuari_avatar'] = $rutaAvatar;
        }

        if (!empty($passNova)) {
            actualitzarContrasenyaUsuari($usuari['id'], password_hash($passNova, PASSWORD_DEFAULT));
        }

        $usuari = obtenirUsuariPerId($usuari['id']);
        $exit = "Perfil actualitzat correctament!";
    }

    if (isset($_POST['eliminar_avatar'])) {
    $usuariActual = obtenirUsuariPerId($_SESSION['usuari_id']);
    
    // Si tenia una foto personalitzada pujada al servidor, l'esborrem per no deixar brossa
    if (!empty($usuariActual['avatar']) && $usuariActual['avatar'] !== 'img/avatars/default.webp' && file_exists('../' . $usuariActual['avatar'])) {
        unlink('../' . $usuariActual['avatar']);
    }

    eliminarAvatarUsuari($_SESSION['usuari_id']);
    $_SESSION['usuari_avatar'] = 'img/avatars/default.webp';
    $missatge = "Foto de perfil eliminada.";
}
}

require_once "../vista/vista-perfil.php";
?>