<h1>Connexion</h1>

<?php if ($erreur): ?>
    <p role="alert"><strong><?= e($erreur) ?></strong></p>
<?php endif; ?>

<form method="post" action="?page=login">
    <p>
        <label for="email">Adresse mail</label><br>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
    </p>
    <p>
        <label for="password">Mot de passe</label><br>
        <input type="password" id="password" name="password" required>
    </p>
    <button type="submit">Se connecter</button>
</form>

<p>Pas encore de compte ? <a href="?page=register">Créer mon profil</a></p>