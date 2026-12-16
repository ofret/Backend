<!-- Oriol Fret -->
<?php
session_start();
require_once "../model/model.php";

if (!isset($_SESSION['usuari_id'])) {
    header('Location: login.php');
    exit();
}

$usuariId = (int)$_SESSION['usuari_id'];
$missatge = "";
$partitAEditar = null;

// Si venim de fer clic a "Editar" (només permet carregar-lo si és seu)
if (isset($_GET['editar_partit'])) {
    $partitTemp = obtenirPartitPerId((int)$_GET['editar_partit']);
    if ($partitTemp && (int)$partitTemp['usuari_id'] === $usuariId) {
        $partitAEditar = $partitTemp;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accio = $_POST['accio'] ?? '';

    if ($accio === 'afegir_partit') {
        $titol = trim($_POST['titol'] ?? '');
        $escut1 = trim($_POST['escut1'] ?? '');
        $alt1 = trim($_POST['alt1'] ?? '');
        $resultat = trim($_POST['resultat'] ?? '');
        $escut2 = trim($_POST['escut2'] ?? '');
        $alt2 = trim($_POST['alt2'] ?? '');

        if (!empty($titol) && !empty($resultat)) {
            afegirPartit($titol, $escut1, $alt1, $resultat, $escut2, $alt2, $usuariId);
            $missatge = "Partit afegit correctament!";
        }
    } elseif ($accio === 'editar_partit') {
        $id = (int)$_POST['partit_id'];
        $titol = trim($_POST['titol'] ?? '');
        $escut1 = trim($_POST['escut1'] ?? '');
        $alt1 = trim($_POST['alt1'] ?? '');
        $resultat = trim($_POST['resultat'] ?? '');
        $escut2 = trim($_POST['escut2'] ?? '');
        $alt2 = trim($_POST['alt2'] ?? '');

        if (!empty($titol) && !empty($resultat)) {
            editarPartitUsuari($id, $usuariId, $titol, $escut1, $alt1, $resultat, $escut2, $alt2);
            $missatge = "Partit actualitzat correctament!";
            $partitAEditar = null;
        }
    } elseif ($accio === 'eliminar_partit') {
        $id = (int)$_POST['partit_id'];
        eliminarPartitUsuari($id, $usuariId);
        $missatge = "Partit eliminat.";
    }
}

$elsMeusPartits = obtenirPartitsPerUsuari($usuariId);

require_once "../vista/vista-gestio-partits.php";
?>