<div class="card contexte">
        <p class="muted">Utilisateur : <strong><?= e($row['username'] ?? '') ?></strong> · E-mail : <strong><?= e($row['email'] ?? '') ?></strong></p>
    </div>
<div class="card form-card">
    <h2><?= $mode === 'ajouter' ? 'Ajouter' : 'Modifier' ?> un utilisateur</h2>
    <?= afficherErreurs($erreurs) ?>
    <form method="POST" novalidate data-validate>
        <?= csrf_field() ?>

        <label for="f_role">Rôle *</label>
        <select id="f_role" name="role" required data-label="Rôle">
            <option value="">Choisir…</option>
            <?php foreach (labels()['role'] as $k => $texte): ?>
            <option value="<?= e($k) ?>" <?= (string) ($val['role'] ?? '') === (string) $k ? 'selected' : '' ?>><?= e($texte) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="f_centre_id">Centre rattaché (comptes « centre »)</label>
        <select id="f_centre_id" name="centre_id" data-label="Centre rattaché">
            <option value="">— Aucun —</option>
            <?php foreach ($options['centre_id'] as $o): ?>
            <option value="<?= (int) $o['id'] ?>" <?= (string) ($val['centre_id'] ?? '') === (string) $o['id'] ? 'selected' : '' ?>><?= e($o['label']) ?></option>
            <?php endforeach; ?>
        </select>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Enregistrer</button>
            <a class="btn" href="liste_utilisateurs.php">Annuler</a>
        </div>
    </form>
</div>
