<!-- Oriol Fret -->
<?php
session_start();
require_once "../model/model.php";

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['usuari'] ?? '');
    $correu = trim($_POST['email'] ?? '');
    $password = $_POST['psw'] ?? '';
    $confirmarPassword = $_POST['c-psw'] ?? '';

    if ($password !== $confirmarPassword) {
        $errors[] = "Les contrasenyes no coincideixen.";
    }
    if (existeixUsuari($correu)) {
        $errors[] = "Aquest correu ja està registrat.";
    }
    if (existeixNomUsuari($nom)) {
        $errors[] = "Aquest nom d'usuari ja està registrat.";
    }

    if (empty($errors)) {
        $passHash = password_hash($password, PASSWORD_DEFAULT);
        registrarUsuari($nom, $correu, $passHash);

        header('Location: login.php');
        exit();
    }
}

require_once "../vista/vista-register.php";
?>