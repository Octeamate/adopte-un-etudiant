<section class="connexion">
    <div class="connexion__visuel" aria-hidden="true"></div>

    <div class="connexion__contenu">
        <form method="post" action="?url=login" class="formulaire">
            <h1 class="apparition">Connexion</h1>

            <?php if ($erreur): ?>
                <p class="alerte alerte--erreur" role="alert"><?= e($erreur) ?></p>
            <?php endif; ?>

            <div class="champ apparition">
                <label class="champ__label" for="email">Adresse mail</label>
                <input class="champ__saisie" type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="prenom.nom@exemple.fr" autocomplete="username" required>
            </div>

            <div class="champ apparition">
                <label class="champ__label" for="password">Mot de passe</label>
                <input class="champ__saisie" type="password" id="password" name="password" autocomplete="current-password" required>
            </div>

            <button type="submit" class="btn btn--noir btn--plein apparition">Se connecter</button>
        </form>

        <p class="connexion__lien">Pas encore de profil ? <a href="?url=register">Créer mon profil</a></p>
    </div>
</section>