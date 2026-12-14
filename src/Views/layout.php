<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titre ?? 'TAKEON') ?> – TAKEON</title>
</head>
<body>
    <header>
        <a href="?page=accueil"><strong>TAKEON</strong></a>

        <nav>
            <?php if (student_id()): ?>
                <a href="?page=compte">Mon compte</a>
                <form method="post" action="?page=logout" style="display:inline">
                    <button type="submit">Se déconnecter</button>
                </form>
            <?php else: ?>
                <a href="?page=login">Se connecter</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <?= $content ?>
    </main>
</body>
</html>