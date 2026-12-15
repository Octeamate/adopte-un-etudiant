<h1>Crée ton profil</h1>

<?php foreach ($erreurs as $erreur): ?>
    <p role="alert"><strong><?= e($erreur) ?></strong></p>
<?php endforeach; ?>

<form method="post" action="?url=register" enctype="multipart/form-data">

    <p>
        <label for="photo">Photo (JPG, PNG ou WebP, 2 Mo max)</label><br>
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
        <label for="email">Adresse mail</label><br>
        <input type="email" id="email" name="email" value="<?= e($student->getEmail()) ?>" required>
    </p>
    <p>
        <label for="password">Mot de passe (8 caractères minimum)</label><br>
        <input type="password" id="password" name="password" minlength="8" required>
    </p>
    <p>
        <label for="portfolio">Portfolio (facultatif)</label><br>
        <input type="url" id="portfolio" name="portfolio" value="<?= e($student->getPortfolio()) ?>" placeholder="https://behance.net/...">
    </p>
    <p>
        <label for="cv">CV (facultatif, PDF, 5 Mo max)</label><br>
        <input type="file" id="cv" name="cv" accept="application/pdf">
    </p>

    <fieldset>
        <legend>Spécialité</legend>
        <?php foreach ($student->getSpecialites() as $val => $texte): ?>
            <label>
                <input type="radio" name="specialite" value="<?= $val ?>"
                    <?= $student->getSpecialite() === $val ? 'checked' : '' ?> required>
                <?= $texte ?>
            </label><br>
        <?php endforeach; ?>
    </fieldset>

    <fieldset>
        <legend>Je cherche</legend>
        <?php foreach ($student->getContrats() as $val => $texte): ?>
            <label>
                <input type="radio" name="contrat" value="<?= $val ?>"
                    <?= $student->getContrat() === $val ? 'checked' : '' ?> required>
                <?= $texte ?>
            </label>
        <?php endforeach; ?>
    </fieldset>

    <button type="submit">Créer mon profil →</button>
</form>

<p>Déjà un compte ? <a href="?url=login">Se connecter</a></p>