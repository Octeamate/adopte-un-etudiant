<a href="?url=compte" class="lien-retour">← Mon compte</a>

<h1 class="apparition">Mes projets</h1>

<?php if ($erreurs !== []): ?>
    <div class="erreurs">
        <?php foreach ($erreurs as $erreur): ?>
            <p class="alerte alerte--erreur" role="alert"><?= e($erreur) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="mes-projets">
    <form method="post" action="?url=projets" enctype="multipart/form-data" class="formulaire apparition">
        <h2>Ajouter un projet</h2>

        <div class="champ">
            <label class="champ__label" for="titre">Titre du projet</label>
            <input class="champ__saisie" type="text" id="titre" name="titre" maxlength="150" value="<?= e($projet->getTitre()) ?>" required>
        </div>

        <div class="champ champ--fichier">
            <label class="champ__label" for="image">Image (JPG, PNG ou WebP, 2 Mo max)</label>
            <input class="champ__saisie" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" required>
        </div>

        <button type="submit" class="btn btn--noir">Ajouter le projet</button>
    </form>

    <div>
        <h2 class="apparition">Mes projets (<?= count($projets) ?>)</h2>

        <?php if ($projets === []): ?>
            <p class="texte-gris">Tu n'as pas encore de projet.</p>
        <?php else: ?>
            <div class="mes-projets__grille">
                <?php foreach ($projets as $p): ?>
                    <div class="apparition">
                        <div class="mes-projets__image cadre-photo">
                            <img src="<?= e($p->getImage()) ?>" alt="<?= e($p->getTitre()) ?>">
                        </div>
                        <div class="mes-projets__bas">
                            <span><?= e($p->getTitre()) ?></span>
                            <form method="post" action="?url=projet-supprimer">
                                <input type="hidden" name="projet_id" value="<?= $p->getId() ?>">
                                <button type="submit" class="btn-lien">Supprimer</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>