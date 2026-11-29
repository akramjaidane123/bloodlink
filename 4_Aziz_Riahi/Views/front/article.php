<?php
require_once __DIR__ . '/../../init.php';
require_once __DIR__ . '/../../Controllers/ArticleC.php';
require_once __DIR__ . '/../../Controllers/CommentC.php';

$id      = (int) ($_GET['id'] ?? 0);
$article = (new ArticleC())->getArticleDetail($id);
if (!$article) {
    afficherErreur(404);
}

$cc     = new CommentC();
$erreur = null;

if (isPost()) {
    $contenu = trim((string) ($_POST['content'] ?? ''));
    if (!AuthC::isAuthenticated()) {
        redirect('Views/front/connexion.php');
    } elseif (!AuthC::validCsrf($_POST['csrf_token'] ?? null)) {
        $erreur = 'Jeton de sécurité invalide. Veuillez réessayer.';
    } elseif ($errs = $cc->validerContenu($contenu)) {
        $erreur = $errs[0];
    } else {
        $commentaire = new Comment($id, (int) $_SESSION['user_id'], $contenu, 'visible');
        if ($cc->addComment($commentaire)) {
            flash('ok', 'Commentaire publié.');
        } else {
            flash('error', "Impossible d'enregistrer votre commentaire.");
        }
        redirect('Views/front/article.php?id=' . $id);
    }
}
$commentaires = $cc->commentairesVisibles($id);

$titre = $article['title'] . ' | BloodLink';
require_once __DIR__ . '/partials/head.php';
require_once __DIR__ . '/partials/spinner.php';
require_once __DIR__ . '/partials/navbar.php';
?>
<main class="site-main">
    <article class="wrap section narrow">
        <?= pullFlash() ?>
        <span class="badge badge-user"><?= e($article['category']) ?></span>
        <h1><?= e($article['title']) ?></h1>
        <p class="muted">Publié le <?= e(dateFr($article['created_at'])) ?><?= $article['author'] ? ' par ' . e($article['author']) : '' ?></p>
        <div class="prose"><?= nl2br(e($article['content'])) ?></div>

        <section aria-labelledby="titre-commentaires">
            <h2 id="titre-commentaires">Commentaires (<?= count($commentaires) ?>)</h2>
            <?php if ($erreur): ?><div class="alert alert-error"><?= e($erreur) ?></div><?php endif; ?>

            <?php if (AuthC::isAuthenticated()): ?>
                <form method="POST" novalidate data-validate>
                    <?= csrf_field() ?>
                    <label for="content">Votre commentaire</label>
                    <textarea id="content" name="content" rows="3" minlength="3" maxlength="1000" required
                              data-label="Commentaire" data-counter="#compteur-commentaire"></textarea>
                    <small id="compteur-commentaire" class="muted">0 / 1000</small>
                    <p><button class="btn btn-primary" type="submit">Publier</button></p>
                </form>
            <?php else: ?>
                <p><a href="<?= e(front('connexion.php')) ?>">Connectez-vous</a> pour commenter.</p>
            <?php endif; ?>

            <?php foreach ($commentaires as $m): ?>
                <div class="card comment">
                    <strong><?= e($m['username']) ?></strong> <span class="muted"><?= e(dateFr($m['created_at'])) ?></span>
                    <p><?= nl2br(e($m['content'])) ?></p>
                </div>
            <?php endforeach; ?>
        </section>
    </article>
</main>
<?php
require_once __DIR__ . '/partials/footer.php';
require_once __DIR__ . '/partials/scripts.php';
