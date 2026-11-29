<?php
require_once __DIR__ . '/../../../init.php';
require_once __DIR__ . '/../../../Controllers/UserC.php';

AuthC::requireRole('admin');

if (!isPost() || !AuthC::validCsrf($_POST['csrf_token'] ?? null)) {
    flash('error', 'Requête invalide.');
    redirect('Views/back/utilisateurs/liste_utilisateurs.php');
}

$ctrl = new UserC();
$id = (int) ($_POST['id'] ?? 0);

if ($id === (int) $_SESSION['user_id']) {
    flash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
    redirect('Views/back/utilisateurs/liste_utilisateurs.php');
}

if ($ctrl->deleteUser($id)) {
    flash('ok', 'Élément supprimé.');
} else {
    flash('error', 'Suppression impossible : des données liées existent ou l\'élément est introuvable.');
}
redirect('Views/back/utilisateurs/liste_utilisateurs.php');
