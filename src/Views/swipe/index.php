<h1>Découvrir</h1>

<nav>
    <a href="?url=decouvrir" <?= $specialite === null ? 'aria-current="page"' : '' ?>>Tout</a>
    <?php foreach ($onglets as $val => $texte): ?>
        <a href="?url=decouvrir&specialite=<?= $val ?>" <?= $specialite === $val ? 'aria-current="page"' : '' ?>><?= $texte ?></a>
    <?php endforeach; ?>
</nav>

<p><a href="?url=selection">Ma sélection (<?= $nbAdoptes ?>)</a></p>

<?php if ($student === null): ?>

    <p>Tu as vu tous les profils<?= $specialite !== null ? ' de cette spécialité' : '' ?>.</p>

    <form method="post" action="?url=recommencer<?= $specialite ? '&specialite=' . $specialite : '' ?>">
        <button type="submit">Revoir les profils passés</button>
    </form>

<?php else: ?>

    <article id="carte" style="touch-action: pan-y; user-select: none;">
        <?php if ($student->getPhoto()): ?>
            <img src="<?= e($student->getPhoto()) ?>" alt="Photo de <?= e($student->getPrenom()) ?>" width="250" draggable="false">
        <?php endif; ?>

        <h2><?= e($student->getPrenom()) ?></h2>
        <p>
            <?= e($student->getSpecialiteLabel()) ?>
            <?php if ($student->getNiveau()): ?> · <?= e($student->getNiveau()) ?><?php endif; ?>
        </p>
        <p><?= e($student->getContratLabel()) ?></p>
    </article>

    <form method="post" action="?url=decouvrir<?= $specialite ? '&specialite=' . $specialite : '' ?>" id="choix-form">
        <input type="hidden" name="student_id" value="<?= $student->getId() ?>">
        <button type="submit" name="choix" value="passer">Passer</button>
        <button type="submit" name="choix" value="adopter">Adopter</button>
    </form>

    <p><a href="?url=etudiant&id=<?= $student->getId() ?>">Voir la fiche</a></p>

    <script src="js/swipe.js"></script>

<?php endif; ?>