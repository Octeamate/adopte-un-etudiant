<section>
    <h1>Le bon talent,<br>en un swipe.</h1>
    <p>Stages et alternances avec les B1·B2 de La Manu.</p>

    <p>
        <a href="?url=decouvrir">Découvrir les talents →</a>
        <a href="?url=galerie">J'ai un besoin précis</a>
    </p>

    <?php if ($student): ?>
        <a href="?url=etudiant&id=<?= $student->getId() ?>">
            <img src="<?= e($student->getPhoto()) ?>" alt="<?= e($student->getPrenom()) ?>, étudiant·e en <?= e($student->getSpecialiteLabel()) ?>" width="300">
        </a>
    <?php endif; ?>
</section>

<section>
    <?php foreach ($specialites as $cle => $label): ?>
        <a href="?url=decouvrir&specialite=<?= e($cle) ?>">
            <?php if ($projets[$cle]): ?>
                <img src="<?= e($projets[$cle]->getImage()) ?>" alt="<?= e($projets[$cle]->getTitre()) ?>" width="200">
            <?php endif; ?>
            <span><?= e($label) ?></span>
        </a>
    <?php endforeach; ?>
</section>