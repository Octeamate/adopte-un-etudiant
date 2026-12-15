<header>
    <a href="?url=accueil"><img src="img/logo.png" alt="Logo TAKEON"></a>   

    <nav>
        <a href="?url=decouvrir">Découvrir</a>
        <a href="?url=galerie">Galerie</a>
        <a href="?url=wizard">Wizard</a>
        <a href="?url=selection">Ma sélection</a>

        <?php if (student_id()): ?>
            <a href="?url=compte">Mon compte</a>
            <form method="post" action="?url=logout" style="display:inline">
                <button type="submit">Se déconnecter</button>
            </form>
        <?php else: ?>
            <a href="?url=login">Se connecter</a>
        <?php endif; ?>
    </nav>
</header>