<h1 class="apparition">Crée ton profil</h1>

<?php if ($erreurs !== []): ?>
    <div class="erreurs">
        <?php foreach ($erreurs as $erreur): ?>
            <p class="alerte alerte--erreur" role="alert"><?= e($erreur) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" action="?url=register" enctype="multipart/form-data" class="inscription">

    <div class="inscription__photo apparition">
        <label class="upload" for="photo">
            <input type="file" id="photo" name="photo" class="upload__input" accept="image/jpeg,image/png,image/webp" data-apercu="#apercu-photo">
            <span class="upload__plus">+</span>
            <img id="apercu-photo" class="upload__apercu" alt="" hidden>
            <span class="upload__texte">Ta photo</span>
        </label>
    </div>

    <div class="inscription__colonne apparition">
        <div class="champ">
            <label class="champ__label" for="prenom">Prénom</label>
            <input class="champ__saisie" type="text" id="prenom" name="prenom" value="<?= e($student->getPrenom()) ?>" required>
        </div>
        <div class="champ">
            <label class="champ__label" for="nom">Nom</label>
            <input class="champ__saisie" type="text" id="nom" name="nom" value="<?= e($student->getNom()) ?>" required>
        </div>
        <div class="champ">
            <label class="champ__label" for="email">E-mail La Manu</label>
            <input class="champ__saisie" type="email" id="email" name="email" value="<?= e($student->getEmail()) ?>" required>
        </div>
        <div class="champ">
            <label class="champ__label" for="password">Mot de passe (8 caractères min.)</label>
            <input class="champ__saisie" type="password" id="password" name="password" minlength="8" required>
        </div>
        <div class="champ">
            <label class="champ__label" for="portfolio">Portfolio (facultatif)</label>
            <input class="champ__saisie" type="url" id="portfolio" name="portfolio" value="<?= e($student->getPortfolio()) ?>" placeholder="https://behance.net/...">
        </div>
        <div class="champ champ--fichier">
            <label class="champ__label" for="cv">CV (facultatif, PDF, 5 Mo max)</label>
            <input class="champ__saisie" type="file" id="cv" name="cv" accept="application/pdf">
        </div>
    </div>

    <div class="inscription__colonne apparition">
        <fieldset class="groupe">
            <legend class="groupe__titre">Spécialité</legend>
            <div class="coche-liste">
                <?php foreach ($student->getSpecialites() as $val => $texte): ?>
                    <label class="coche coche--<?= $val ?>">
                        <input type="radio" name="specialite" value="<?= $val ?>" class="coche__case" <?= $student->getSpecialite() === $val ? 'checked' : '' ?> required>
                        <span class="coche__carre"></span>
                        <?= $texte ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <fieldset class="groupe">
            <legend class="groupe__titre">Je cherche</legend>
            <div class="choix-liste">
                <?php foreach ($student->getContrats() as $val => $texte): ?>
                    <label class="choix">
                        <input type="radio" name="contrat" value="<?= $val ?>" class="choix__case" <?= $student->getContrat() === $val ? 'checked' : '' ?> required>
                        <span class="choix__texte"><?= $texte ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <button type="submit" class="btn btn--noir">Créer mon profil <span class="fleche">→</span></button>

        <p class="connexion__lien">Déjà un compte ? <a href="?url=login">Se connecter</a></p>
    </div>
</form>