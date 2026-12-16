<!-- Oriol Fret -->
<?php
session_start();
require_once "../model/model.php";

if (!isset($_SESSION['usuari_id']) || ($_SESSION['usuari_rol'] ?? '') !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$missatge = "";
$partitAEditar = null;

// Si venim de fer clic al botó "Editar" (GET ?editar_partit=ID)
if (isset($_GET['editar_partit'])) {
    $partitAEditar = obtenirPartitPerId((int)$_GET['editar_partit']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accio = $_POST['accio'] ?? '';

    if ($accio === 'canviar_rol') {
        $id = (int)$_POST['usuari_id'];
        $nouRol = $_POST['nou_rol'] === 'admin' ? 'admin' : 'usuari';
        if ($id !== (int)$_SESSION['usuari_id']) {
            canviarRolUsuari($id, $nouRol);
            $missatge = "Rol d'usuari actualitzat.";
        }
    } elseif ($accio === 'eliminar_usuari') {
        $id = (int)$_POST['usuari_id'];
        if ($id !== (int)$_SESSION['usuari_id']) {
            eliminarUsuari($id);
            $missatge = "Usuari eliminat correctament. Els seus partits han quedat pendents de reassignar.";
        }
    } elseif ($accio === 'reassignar_partit') {
        $partitId = (int)($_POST['partit_id'] ?? 0);
        $nouUsuariId = (int)($_POST['nou_usuari_id'] ?? 0);
        if ($partitId > 0 && $nouUsuariId > 0) {
            assignarAutorAPartit($partitId, $nouUsuariId);
            $missatge = "Partit reassignat correctament al nou usuari!";
        }
    } elseif ($accio === 'afegir_partit') {
        $titol = trim($_POST['titol'] ?? '');
        $escut1 = trim($_POST['escut1'] ?? '');
        $alt1 = trim($_POST['alt1'] ?? '');
        $resultat = trim($_POST['resultat'] ?? '');
        $escut2 = trim($_POST['escut2'] ?? '');
        $alt2 = trim($_POST['alt2'] ?? '');

        if (!empty($titol) && !empty($resultat)) {
            afegirPartit($titol, $escut1, $alt1, $resultat, $escut2, $alt2, $_SESSION['usuari_id']);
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
            editarPartit($id, $titol, $escut1, $alt1, $resultat, $escut2, $alt2);
            $missatge = "Partit actualitzat correctament!";
            $partitAEditar = null;
        }
    } elseif ($accio === 'eliminar_partit') {
        $id = (int)$_POST['partit_id'];
        eliminarPartit($id);
        $missatge = "Partit eliminat.";
    }
}

$usuaris = obtenirTotsElsUsuaris();
$partitsSenseAutor = obtenirPartitsSenseAutor();
$partits = obtenirPartitsPerPagina(1, 50, 'recent');

require_once "../vista/vista-admin.php";
?>