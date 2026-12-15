<section class="accueil">
    <div class="accueil__texte">
        <h1 class="accueil__titre">Le bon talent,<br>en un swipe.</h1>
        <p class="accueil__intro">Stages et alternances avec les B1·B2 de La Manu.</p>

        <div class="accueil__boutons">
            <a href="?url=decouvrir" class="btn btn--noir">Découvrir les talents →</a>
            <a href="?url=galerie" class="btn btn--contour">J'ai un besoin précis</a>
        </div>
    </div>

    <?php if ($student): ?>
        <a href="?url=etudiant&id=<?= $student->getId() ?>" class="accueil__photo">
            <img src="<?= e($student->getPhoto()) ?>" alt="<?= e($student->getPrenom()) ?>, étudiant·e en <?= e($student->getSpecialiteLabel()) ?>">
        </a>
    <?php endif; ?>
</section>

<section class="specialites">
    <?php foreach ($specialites as $cle => $label): ?>
        <a href="?url=decouvrir&specialite=<?= e($cle) ?>" class="carte-spe">
            <div class="carte-spe__image">
                <?php if ($projets[$cle]): ?>
                    <img src="<?= e($projets[$cle]->getImage()) ?>" alt="<?= e($projets[$cle]->getTitre()) ?>">
                <?php endif; ?>
            </div>
            <span class="tag tag--<?= e($cle) ?> carte-spe__nom"><?= e($label) ?></span>
        </a>
    <?php endforeach; ?>
</section>