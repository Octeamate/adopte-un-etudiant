<section class="accueil">
    <div class="accueil__texte">
        <h1 class="accueil__titre apparition">Le bon talent,<br>en un swipe.</h1>
        <p class="accueil__intro apparition">Stages et alternances avec les B1·B2 de La Manu.</p>

        <div class="accueil__boutons apparition">
            <a href="?url=decouvrir" class="btn btn--noir">Découvrir les talents <span class="fleche">→</span></a>
            <a href="?url=wizard" class="btn btn--contour">J'ai un besoin précis</a>
        </div>
    </div>

    <?php if ($student): ?>
        <a href="?url=etudiant&id=<?= $student->getId() ?>" class="accueil__photo cadre-photo cadre-photo--<?= e($student->getSpecialite()) ?>">
            <img src="<?= e($student->getPhoto()) ?>" alt="<?= e($student->getPrenom()) ?>, étudiant·e en <?= e($student->getSpecialiteLabel()) ?>">
        </a>
    <?php endif; ?>
</section>

<section class="specialites">
    <?php foreach ($specialites as $cle => $label): ?>
        <a href="?url=decouvrir&specialite=<?= e($cle) ?>" class="carte-spe apparition">
            <span class="carte-spe__image cadre-photo cadre-photo--<?= e($cle) ?>">
                <?php if ($projets[$cle]): ?>
                    <img src="<?= e($projets[$cle]->getImage()) ?>" alt="<?= e($projets[$cle]->getTitre()) ?>">
                <?php else: ?>
                    <img src="img/wizard/<?= e($cle) ?>.jpg" alt="">
                <?php endif; ?>
            </span>
            <span class="tag tag--<?= e($cle) ?> carte-spe__nom"><?= e($label) ?></span>
        </a>
    <?php endforeach; ?>
</section>