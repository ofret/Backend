<!-- Oriol Fret -->
<?php
session_start();
require_once '../vendor/autoload.php';
require_once '../model/config.php';
require_once '../model/model.php';

// Configuració de l'aplicació OAuth de GitHub i claus d'accés
$config = [
    'callback' => GITHUB_CALLBACK_URL,
    'providers' => [
        'GitHub' => [
            'enabled' => true,
            'keys' => [
                'id'     => GITHUB_CLIENT_ID,
                'secret' => GITHUB_CLIENT_SECRET,
            ],
            'scope' => 'user:email',
            // Desactiva la comprovació SSL en local perquè el tallafocs/antivirus no bloquegi la petició
            'curl_options' => [
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
            ],
        ],
    ],
];

try {
    // Redirigeix l'usuari a GitHub per iniciar sessió i recull les dades del seu perfil
    $hybridauth = new \Hybridauth\Hybridauth($config);
    $adapter = $hybridauth->authenticate('GitHub');
    $userProfile = $adapter->getUserProfile();

    $githubId  = $userProfile->identifier;
    $email     = $userProfile->email;
    $nomUsuari = $userProfile->displayName ?? $userProfile->firstName ?? 'UsuariGitHub';

    // Comprova si l'usuari ja existeix a la base de dades; si no, el registra automàticament
    $usuari = obtenirUsuariPerGithubOEmail($githubId, $email);

    if (!$usuari) {
        registrarUsuariGithub($nomUsuari, $email, $githubId);
        $usuari = obtenirUsuariPerGithubOEmail($githubId, $email);
    }

    // Inicia la sessió al nostre web, tanca la connexió temporal amb GitHub i redirigeix a l'inici
    $_SESSION['usuari_id']     = $usuari['id'];
    $_SESSION['usuari_nom']    = $usuari['nom_usuari'];
    $_SESSION['usuari_avatar'] = $usuari['avatar'] ?? 'img/avatars/default.webp';
    $_SESSION['usuari_rol']    = $usuari['rol'] ?? 'usuari';
    $_SESSION['ultim_acces']   = time();

    $adapter->disconnect();
    header('Location: ../index.php');
    exit;

} catch (\Exception $e) {
    // Mostra un missatge si falla la connexió o l'autenticació amb GitHub
    die('Error amb GitHub Login: ' . $e->getMessage());
}