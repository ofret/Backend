<!-- Oriol Fret -->
<?php
session_start();
require_once "../model/model.php";

if (isset($_SESSION['usuari_id'])) {
    actualitzarRememberToken($_SESSION['usuari_id'], null);
}

if (isset($_COOKIE['remember_me'])) {
    setcookie('remember_me', '', time() - 3600, '/');
}

session_unset();
session_destroy();

header('Location: ../index.php');
exit();
?>