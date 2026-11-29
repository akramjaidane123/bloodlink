<?php
require_once __DIR__ . '/../../init.php';

if (AuthC::isAuthenticated()) {
    redirect(accueilPour((string) ($_SESSION['role'] ?? '')));
}

$erreurs = [];
$ancien  = ['username' => '', 'email' => ''];
if (isPost()) {
    $erreurs = (new AuthC())->register($_POST);
    $ancien  = ['username' => $_POST['username'] ?? '', 'email' => $_POST['email'] ?? ''];
    if (!$erreurs) {
        redirect('Views/front/connexion.php?inscrit=1');
    }
}

$titre = 'Inscription | BloodLink';
require_once __DIR__ . '/partials/head.php';
require_once __DIR__ . '/partials/spinner.php';
require_once __DIR__ . '/partials/navbar.php';
?>
<main class="site-main">
    <div class="auth-wrap">
        <div class="card auth-card">
            <h1>Créer un compte</h1>
            <?= afficherErreurs($erreurs) ?>

            <form method="POST" novalidate data-validate>
                <?= csrf_field() ?>
                <label for="username">Nom d'utilisateur</label>
                <input type="text" id="username" name="username" required minlength="3" maxlength="50"
                       pattern="[A-Za-z0-9_\-]+" data-label="Nom d'utilisateur"
                       data-pattern-message="lettres, chiffres, _ ou - uniquement"
                       value="<?= e($ancien['username']) ?>">

                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" required data-label="E-mail" value="<?= e($ancien['email']) ?>">

                <label for="password">Mot de passe (min. 8 caractères)</label>
                <input type="password" id="password" name="password" required minlength="8"
                       autocomplete="new-password" data-label="Mot de passe">

                <label for="password_confirm">Confirmer le mot de passe</label>
                <input type="password" id="password_confirm" name="password_confirm" required
                       autocomplete="new-password" data-label="Confirmation" data-match="#password">

                <button type="submit" class="btn btn-primary btn-block">Créer mon compte</button>
            </form>
            <p class="switch-link">Déjà un compte ? <a href="<?= e(front('connexion.php')) ?>">Se connecter</a></p>
        </div>
    </div>
</main>
<?php
require_once __DIR__ . '/partials/footer.php';
require_once __DIR__ . '/partials/scripts.php';
