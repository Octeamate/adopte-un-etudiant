<p><a href="?url=compte">← Mon compte</a></p>

<h1>Mes projets</h1>

<?php foreach ($erreurs as $erreur): ?>
    <p role="alert"><strong><?= e($erreur) ?></strong></p>
<?php endforeach; ?>

<h2>Ajouter un projet</h2>

<form method="post" action="?url=projets" enctype="multipart/form-data">
    <p>
        <label for="titre">Titre du projet</label><br>
        <input type="text" id="titre" name="titre" maxlength="150" value="<?= e($projet->getTitre()) ?>" required>
    </p>
    <p>
        <label for="image">Image (JPG, PNG ou WebP, 2 Mo max)</label><br>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" required>
    </p>
    <button type="submit">Ajouter le projet</button>
</form>

<h2>Mes projets (<?= count($projets) ?>)</h2>

<?php if ($projets === []): ?>
    <p>Tu n'as pas encore de projet.</p>
<?php else: ?>
    <ul>
        <?php foreach ($projets as $p): ?>
            <li>
                <img src="<?= e($p->getImage()) ?>" alt="<?= e($p->getTitre()) ?>" width="150">
                <?= e($p->getTitre()) ?>

                <form method="post" action="?url=projet-supprimer" style="display:inline">
                    <input type="hidden" name="projet_id" value="<?= $p->getId() ?>">
                    <button type="submit">Supprimer</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>