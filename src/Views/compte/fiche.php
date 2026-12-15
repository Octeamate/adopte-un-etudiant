<a href="?url=compte" class="lien-retour">← Mon compte</a>

<h1 class="apparition">Ma fiche</h1>

<?php if ($ok): ?>
    <p class="alerte alerte--succes erreurs" role="status">Fiche enregistrée.</p>
<?php endif; ?>

<?php if ($erreurs !== []): ?>
    <div class="erreurs">
        <?php foreach ($erreurs as $erreur): ?>
            <p class="alerte alerte--erreur" role="alert"><?= e($erreur) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" action="?url=fiche" enctype="multipart/form-data" class="formulaire formulaire--fiche apparition">

    <div class="champ champ--fichier champ--large">
        <span class="champ__label">Photo</span>
        <div class="fiche-photo">
            <span class="fiche-photo__image cadre-photo cadre-photo--<?= e($student->getSpecialite()) ?> est-visible">
                <?php if ($student->getPhoto()): ?>
                    <img id="apercu-photo" src="<?= e($student->getPhoto()) ?>" alt="Photo actuelle">
                <?php else: ?>
                    <img id="apercu-photo" alt="" hidden>
                <?php endif; ?>
            </span>
            <div>
                <label for="photo" class="texte-gris">Changer la photo (JPG, PNG ou WebP, 2 Mo max)</label>
                <input class="champ__saisie" type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" data-apercu="#apercu-photo">
            </div>
        </div>
    </div>

    <div class="champ">
        <label class="champ__label" for="prenom">Prénom</label>
        <input class="champ__saisie" type="text" id="prenom" name="prenom" value="<?= e($student->getPrenom()) ?>" required>
    </div>
    <div class="champ">
        <label class="champ__label" for="nom">Nom</label>
        <input class="champ__saisie" type="text" id="nom" name="nom" value="<?= e($student->getNom()) ?>" required>
    </div>

    <div class="champ">
        <label class="champ__label" for="specialite">Spécialité</label>
        <select class="champ__saisie" id="specialite" name="specialite">
            <?php foreach ($student->getSpecialites() as $val => $texte): ?>
                <option value="<?= $val ?>" <?= $student->getSpecialite() === $val ? 'selected' : '' ?>><?= $texte ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="champ">
        <label class="champ__label" for="niveau">Niveau</label>
        <select class="champ__saisie" id="niveau" name="niveau">
            <option value="">—</option>
            <?php foreach ($student->getNiveaux() as $val => $texte): ?>
                <option value="<?= $val ?>" <?= $student->getNiveau() === $val ? 'selected' : '' ?>><?= $texte ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="champ">
        <label class="champ__label" for="contrat">Je cherche</label>
        <select class="champ__saisie" id="contrat" name="contrat">
            <?php foreach ($student->getContrats() as $val => $texte): ?>
                <option value="<?= $val ?>" <?= $student->getContrat() === $val ? 'selected' : '' ?>><?= $texte ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="champ">
        <label class="champ__label" for="ville">Ville</label>
        <input class="champ__saisie" type="text" id="ville" name="ville" value="<?= e($student->getVille()) ?>">
    </div>

    <div class="champ champ--large">
        <label class="champ__label" for="description">Description (255 caractères max)</label>
        <textarea class="champ__saisie" id="description" name="description" maxlength="255" rows="3"><?= e($student->getDescription()) ?></textarea>
    </div>

    <div class="champ">
        <label class="champ__label" for="competences">Compétences (séparées par des virgules)</label>
        <input class="champ__saisie" type="text" id="competences" name="competences" value="<?= e($student->getCompetences()) ?>">
    </div>

    <div class="champ">
        <label class="champ__label" for="outils">Outils (séparés par des virgules)</label>
        <input class="champ__saisie" type="text" id="outils" name="outils" value="<?= e($student->getOutils()) ?>">
    </div>

    <div class="champ">
        <label class="champ__label" for="portfolio">Portfolio</label>
        <input class="champ__saisie" type="url" id="portfolio" name="portfolio" value="<?= e($student->getPortfolio()) ?>" placeholder="https://behance.net/...">
    </div>

    <div class="champ champ--fichier">
        <label class="champ__label" for="cv">Changer le CV (PDF, 5 Mo max)</label>
        <?php if ($student->getCv()): ?>
            <a href="<?= e($student->getCv()) ?>" target="_blank" class="texte-gris">Voir mon CV actuel ↗</a>
        <?php endif; ?>
        <input class="champ__saisie" type="file" id="cv" name="cv" accept="application/pdf">
    </div>

    <button type="submit" class="btn btn--noir">Enregistrer</button>
</form>