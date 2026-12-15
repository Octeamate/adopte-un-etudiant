<header class="header">
    <div class="header__contenu">
        <a href="?url=accueil" class="header__logo"><img src="img/logo.png" alt="TAKEON, accueil"></a>

        <button type="button" class="header__burger" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="menu">
            <span></span><span></span>
        </button>

        <nav class="header__nav" id="menu">
            <a href="?url=decouvrir" class="header__lien">Découvrir</a>
            <a href="?url=galerie" class="header__lien">Galerie</a>
            <a href="?url=wizard" class="header__lien">Wizard</a>
            <a href="?url=selection" class="header__lien">Ma sélection</a>

            <?php if (student_id()): ?>
                <a href="?url=compte" class="header__lien">Mon compte</a>
                <form method="post" action="?url=logout" class="header__form">
                    <button type="submit" class="header__lien">Se déconnecter</button>
                </form>
            <?php else: ?>
                <a href="?url=login" class="btn btn--contour btn--petit header__connexion">Se connecter</a>
            <?php endif; ?>
        </nav>
    </div>
</header>