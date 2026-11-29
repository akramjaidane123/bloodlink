<?php
require_once __DIR__ . '/../../init.php';

if (AuthC::isAuthenticated()) {
    redirect(accueilPour((string) ($_SESSION['role'] ?? '')));
}

$erreurs = [];
if (isPost()) {
    $erreurs = (new AuthC())->login($_POST);
    if (!$erreurs) {
        redirect(accueilPour((string) $_SESSION['role']));
    }
}
$inscrit = !empty($_GET['inscrit']);

$titre = 'Connexion | BloodLink';
require_once __DIR__ . '/partials/head.php';
require_once __DIR__ . '/partials/spinner.php';
require_once __DIR__ . '/partials/navbar.php';
?>
<main class="site-main">
    <div class="auth-wrap">
        <div class="card auth-card">
            <h1>Connexion</h1>
            <?= afficherErreurs($erreurs) ?>
            <?php if ($inscrit): ?>
                <div class="alert alert-success">Compte créé avec succès, vous pouvez maintenant vous connecter.</div>
            <?php endif; ?>

            <form method="POST" novalidate data-validate>
                <?= csrf_field() ?>
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" required autocomplete="email" data-label="E-mail">

                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required autocomplete="current-password" data-label="Mot de passe">

                <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
            </form>
            <p class="switch-link">Pas encore de compte ? <a href="<?= e(front('inscription.php')) ?>">S'inscrire</a></p>
        </div>
    </div>
</main>
<?php
require_once __DIR__ . '/partials/footer.php';
require_once __DIR__ . '/partials/scripts.php';
