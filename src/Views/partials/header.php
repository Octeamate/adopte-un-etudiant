<header>


    <a href="index.php?page=accueil">
        <img src="" alt="Logo TAKEON">
    </a>

    <nav>
        <?php if (student_id()): ?>
            <a href="index.php?page=compte">Mon compte</a>
            <form method="post" action="index.php?page=logout" style="display:inline">
                <button type="submit">Se déconnecter</button>
            </form>
        <?php else: ?>
            <a href="index.php?page=login">Se connecter</a>
        <?php endif; ?>

        <ul>
            <li>
                <a href="index.php?page=accueil">Découvrir</a>
            </li>
            <li>
                <a href="index.php?page=galerie">Galerie</a>
            </li>
            <li>
                <a href="index.php?page=wizard">Wizard</a>
            </li>
            <li>
                <a href="index.php?page=contact">Contact</a>
            </li>
        </ul>
    </nav>
</header>