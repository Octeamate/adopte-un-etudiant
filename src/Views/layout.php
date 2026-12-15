<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titre ?? 'TAKEON') ?> – TAKEON</title>
</head>
<body>
    <header>
        <a href="?url=accueil"><strong>TAKEON</strong></a>

        <nav>
            <a href="?url=decouvrir">Découvrir</a>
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

    <main>
        <?= $content ?>
    </main>
</body>
</html>