<?php
require_once __DIR__ . '/../../../init.php';
require_once __DIR__ . '/../../../Controllers/UserC.php';

AuthC::requireRole('admin');

$ctrl = new UserC();
$lignes = $ctrl->listeUsers();

$titre = 'Comptes utilisateurs | BloodLink Admin';
require_once __DIR__ . '/../partials/debut.php';
?>
<?= pullFlash() ?>
<section class="card" data-table>
    <div class="toolbar">
        <input type="search" class="t-search" placeholder="Rechercher…" aria-label="Rechercher">

    </div>
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th data-sort>ID</th><th data-sort>Utilisateur</th><th data-sort>E-mail</th><th data-sort>Rôle</th><th data-sort>Centre</th><th data-sort>Créé le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lignes as $ligne): ?>
                <tr>
                    <td><?= (int) ($ligne['id'] ?? 0) ?></td>
                    <td><?= e(mb_strimwidth((string) ($ligne['username'] ?? ''), 0, 70, '…')) ?></td>
                    <td><?= e(mb_strimwidth((string) ($ligne['email'] ?? ''), 0, 70, '…')) ?></td>
                    <td><?= badge('role', $ligne['role'] ?? null) ?></td>
                    <td><?= e(mb_strimwidth((string) ($ligne['centre'] ?? ''), 0, 70, '…')) ?></td>
                    <td><?= e(dateFr($ligne['created_at'] ?? null)) ?></td>
                    <td class="actions">
                        <a class="btn btn-sm" href="modifier_utilisateur.php?id=<?= (int) $ligne['id'] ?>">Modifier</a>
                        <?php if ((int) $ligne['id'] !== (int) $_SESSION['user_id']): ?>
                        <form class="inline-form" method="POST" action="supprimer_utilisateur.php" data-confirm="Supprimer ce compte ?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $ligne['id'] ?>">
                            <button class="btn btn-sm btn-danger" type="submit">Supprimer</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if (!$lignes): ?><p class="muted">Aucun élément.</p><?php endif; ?>
    <div class="pager"></div>
</section>
<?php require_once __DIR__ . '/../partials/fin.php'; ?>
