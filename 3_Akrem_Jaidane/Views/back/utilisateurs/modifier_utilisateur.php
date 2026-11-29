<?php
require_once __DIR__ . '/../../../init.php';
require_once __DIR__ . '/../../../Controllers/UserC.php';
require_once __DIR__ . '/../../../Controllers/CentreC.php';

AuthC::requireRole('admin');

$ctrl = new UserC();
$id = (int) ($_GET['id'] ?? 0);
$row = $ctrl->getUser($id);
if (!$row) {
    afficherErreur(404);
}

$erreurs = [];
$utilisateur = User::fromArray($row);

if (isPost()) {
    if (!AuthC::validCsrf($_POST['csrf_token'] ?? null)) {
        $erreurs[] = 'Jeton de sécurité invalide. Veuillez réessayer.';
    } else {
        $utilisateur = User::fromArray($_POST);
        $utilisateur->setId($id);
        $erreurs = $ctrl->valider($utilisateur);
        if (!$erreurs) {
            if ($ctrl->updateUser($utilisateur, $id)) {
                flash('ok', 'Modification enregistrée.');
                redirect('Views/back/utilisateurs/liste_utilisateurs.php');
            }
            $erreurs[] = "Enregistrement impossible : données invalides ou doublon.";
        }
    }
}

$mode = 'modifier';
$val = $utilisateur->toArray();
$options = [
    'centre_id' => (new CentreC())->options(),
];
$titre = 'Modifier un utilisateur | BloodLink Admin';
require_once __DIR__ . '/../partials/debut.php';
require __DIR__ . '/_form_utilisateur.php';
require_once __DIR__ . '/../partials/fin.php';
