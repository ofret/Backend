<!-- Oriol Fret -->
<?php
session_start();
require_once "../model/config.php";
require_once "../model/model.php";

define('RECAPTCHA_SITE_KEY', '6Le_AUAuAAAAAI5mQIvvtxw7h-6coMeXgC3XK1Ov');
define('RECAPTCHA_SECRET_KEY', '6Le_AUAuAAAAAItniD1GEobmrE0foGK6BgwBvf4T');

// Si ja té sessió activa o cookie vàlida de "Recorda'm", entra directe
if (isset($_SESSION['usuari_id'])) {
    header('Location: ../index.php');
    exit();
} elseif (isset($_COOKIE['remember_me'])) {
    $usuariCookie = obtenirUsuariPerRememberToken($_COOKIE['remember_me']);
    if ($usuariCookie) {
        $_SESSION['usuari_id'] = $usuariCookie['id'];
        $_SESSION['usuari_nom'] = $usuariCookie['nom_usuari'];
        $_SESSION['usuari_avatar'] = $usuariCookie['avatar'] ?? 'img/avatars/default.webp';
        $_SESSION['usuari_rol'] = $usuariCookie['rol'] ?? 'usuari';
        $_SESSION['ultim_acces'] = time();
        header('Location: ../index.php');
        exit();
    }
}

if (!isset($_SESSION['intents_login'])) {
    $_SESSION['intents_login'] = 0;
}

$errors = [];
$mostrarCaptcha = ($_SESSION['intents_login'] >= 3);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correu = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $recordam = isset($_POST['recordam']);

    if ($mostrarCaptcha) {
        $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';
        if (empty($recaptchaResponse)) {
            $errors[] = "Has de verificar que no ets un robot (reCAPTCHA).";
        } else {
            $url = 'https://www.google.com/recaptcha/api/siteverify';
            $dades = [
                'secret'   => RECAPTCHA_SECRET_KEY,
                'response' => $recaptchaResponse,
                'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
            ];

            $opcions = [
                'http' => [
                    'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                    'method'  => 'POST',
                    'content' => http_build_query($dades)
                ]
            ];
            $context  = stream_context_create($opcions);
            $resultat = @file_get_contents($url, false, $context);
            $respostaJson = json_decode($resultat, true);

            if (empty($respostaJson['success'])) {
                $errors[] = "La verificació del reCAPTCHA ha fallat. Torna-ho a intentar.";
            }
        }
    }

    if (empty($errors)) {
        $usuari = obtenirUsuariPerCorreu($correu);

        if ($usuari && password_verify($password, $usuari['contrasenya'])) {
            $_SESSION['intents_login'] = 0;

            $_SESSION['usuari_id'] = $usuari['id'];
            $_SESSION['usuari_nom'] = $usuari['nom_usuari'];
            $_SESSION['usuari_avatar'] = $usuari['avatar'] ?? 'img/avatars/default.webp';
            $_SESSION['usuari_rol'] = $usuari['rol'] ?? 'usuari';
            $_SESSION['ultim_acces'] = time();

            if ($recordam) {
                $token = bin2hex(random_bytes(32));
                actualitzarRememberToken($usuari['id'], $token);
                setcookie('remember_me', $token, time() + (30 * 24 * 60 * 60), '/', '', false, true);
            } else {
                actualitzarRememberToken($usuari['id'], null);
                setcookie('remember_me', '', time() - 3600, '/');
            }

            header('Location: ../index.php');
            exit();
        } else {
            $_SESSION['intents_login']++;
            $mostrarCaptcha = ($_SESSION['intents_login'] >= 3);
            $errors[] = "El correu o la contrasenya són incorrectes.";
        }
    }
}

require_once "../vista/vista-login.php";
?>