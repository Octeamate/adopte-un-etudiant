<p><a href="?url=compte">← Mon compte</a></p>

<h1>Ma fiche</h1>

<?php if ($ok): ?>
    <p role="status"><strong>Fiche enregistrée.</strong></p>
<?php endif; ?>

<?php foreach ($erreurs as $erreur): ?>
    <p role="alert"><strong><?= e($erreur) ?></strong></p>
<?php endforeach; ?>

<form method="post" action="?url=fiche" enctype="multipart/form-data">

    <p>
        <?php if ($student->getPhoto()): ?>
            <img src="<?= e($student->getPhoto()) ?>" alt="Photo actuelle" width="100"><br>
        <?php endif; ?>
        <label for="photo">Changer la photo (JPG, PNG ou WebP, 2 Mo max)</label><br>
        <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
    </p>

    <p>
        <label for="prenom">Prénom</label><br>
        <input type="text" id="prenom" name="prenom" value="<?= e($student->getPrenom()) ?>" required>
    </p>
    <p>
        <label for="nom">Nom</label><br>
        <input type="text" id="nom" name="nom" value="<?= e($student->getNom()) ?>" required>
    </p>

    <p>
        <label for="specialite">Spécialité</label><br>
        <select id="specialite" name="specialite">
            <?php foreach ($student->getSpecialites() as $val => $texte): ?>
                <option value="<?= $val ?>" <?= $student->getSpecialite() === $val ? 'selected' : '' ?>><?= $texte ?></option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        <label for="niveau">Niveau</label><br>
        <select id="niveau" name="niveau">
            <option value="">—</option>
            <?php foreach ($student->getNiveaux() as $val => $texte): ?>
                <option value="<?= $val ?>" <?= $student->getNiveau() === $val ? 'selected' : '' ?>><?= $texte ?></option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        <label for="contrat">Je cherche</label><br>
        <select id="contrat" name="contrat">
            <?php foreach ($student->getContrats() as $val => $texte): ?>
                <option value="<?= $val ?>" <?= $student->getContrat() === $val ? 'selected' : '' ?>><?= $texte ?></option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        <label for="ville">Ville</label><br>
        <input type="text" id="ville" name="ville" value="<?= e($student->getVille()) ?>">
    </p>

    <p>
        <label for="description">Description (255 caractères max)</label><br>
        <textarea id="description" name="description" maxlength="255" rows="3"><?= e($student->getDescription()) ?></textarea>
    </p>

    <p>
        <label for="competences">Compétences (séparées par des virgules)</label><br>
        <input type="text" id="competences" name="competences" value="<?= e($student->getCompetences()) ?>">
    </p>

    <p>
        <label for="outils">Outils (séparés par des virgules)</label><br>
        <input type="text" id="outils" name="outils" value="<?= e($student->getOutils()) ?>">
    </p>

    <p>
        <label for="portfolio">Portfolio</label><br>
        <input type="url" id="portfolio" name="portfolio" value="<?= e($student->getPortfolio()) ?>" placeholder="https://behance.net/...">
    </p>

    <p>
        <?php if ($student->getCv()): ?>
            <a href="<?= e($student->getCv()) ?>" target="_blank">Voir mon CV actuel</a><br>
        <?php endif; ?>
        <label for="cv">Changer le CV (PDF, 5 Mo max)</label><br>
        <input type="file" id="cv" name="cv" accept="application/pdf">
    </p>

    <button type="submit">Enregistrer</button>
</form>