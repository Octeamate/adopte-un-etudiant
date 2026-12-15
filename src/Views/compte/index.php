<aside>
    <?php if ($student->getPhoto()): ?>
        <img src="<?= e($student->getPhoto()) ?>" alt="Ma photo" width="150">
    <?php endif; ?>

    <h2><?= e($student->getNomComplet()) ?></h2>
    <p><?= e($student->getSpecialiteLabel()) ?></p>
</aside>

<section>
    <h1>Mon compte</h1>

    <form method="post" action="?url=visibilite">
        Profil visible par les entreprises :
        <strong><?= $student->getVisible() ? 'Oui' : 'Non' ?></strong>
        <button type="submit">
            <?= $student->getVisible() ? 'Masquer mon profil' : 'Rendre mon profil visible' ?>
        </button>
    </form>

    <ul>
        <li><a href="?url=fiche">Ma fiche ›</a></li>
        <li><a href="?url=etudiant&id=<?= $student->getId() ?>">Voir mon profil public ›</a></li>
        <li><a href="?url=fiche">Ma fiche ›</a></li>
        <li><a href="?url=projets">Mes projets ›</a></li>
    </ul>

    <form method="post" action="?url=logout">
        <button type="submit">Se déconnecter</button>
    </form>
</section>