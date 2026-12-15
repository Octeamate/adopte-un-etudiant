<?php if ($proprietaire): ?>
    <div class="fiche-proprietaire alerte">
        C'est ta fiche publique, telle que la voient les entreprises.
        <a href="?url=fiche"><strong>Modifier ma fiche</strong></a>
        <?php if (!$student->getVisible()): ?>
            <br><strong>Ton profil est masqué : les visiteurs ne peuvent pas le voir.</strong>
        <?php endif; ?>
    </div>
<?php endif; ?>

<section class="fiche">
    <div class="fiche__photo cadre-photo cadre-photo--<?= e($student->getSpecialite()) ?>">
        <?php if ($student->getPhoto()): ?>
            <img src="<?= e($student->getPhoto()) ?>" alt="Photo de <?= e($student->getPrenom()) ?>">
        <?php endif; ?>
    </div>

    <div>
        <h1 class="fiche__nom apparition"><?= e($student->getNomComplet()) ?></h1>

        <div class="fiche__meta apparition">
            <span class="tag tag--<?= e($student->getSpecialite()) ?>"><?= e($student->getSpecialiteLabel()) ?></span>
            <span>
                <?= e($student->getContratLabel()) ?>
                <?php if ($student->getNiveau()): ?> · <?= e($student->getNiveau()) ?><?php endif; ?>
                <?php if ($student->getVille()): ?> · <?= e($student->getVille()) ?><?php endif; ?>
            </span>
        </div>

        <?php if ($student->getDescription()): ?>
            <p class="fiche__bio apparition"><?= e($student->getDescription()) ?></p>
        <?php endif; ?>

        <div class="fiche__boutons apparition">
            <?php if ($adopte): ?>
                <a href="?url=selection" class="fiche__adopte">Adopté·e ✓</a>
            <?php else: ?>
                <form method="post" action="?url=adopter" class="js-adopter" data-message="<?= e($student->getPrenom()) ?> ajouté·e à ta sélection.">
                    <input type="hidden" name="student_id" value="<?= $student->getId() ?>">
                    <button type="submit" class="btn btn--rose">Adopter</button>
                </form>
            <?php endif; ?>

            <a href="mailto:<?= e($student->getEmail()) ?>" class="btn btn--contour">Contacter</a>
        </div>

        <dl class="fiche__infos apparition">
            <?php if ($student->getOutils()): ?>
                <div class="fiche__info">
                    <dt>Outils</dt>
                    <dd><?= e($student->getOutils()) ?></dd>
                </div>
            <?php endif; ?>

            <?php if ($student->getCompetences()): ?>
                <div class="fiche__info">
                    <dt>Compétences</dt>
                    <dd><?= e($student->getCompetences()) ?></dd>
                </div>
            <?php endif; ?>

            <?php if ($student->getPortfolio()): ?>
                <div class="fiche__info">
                    <dt>Portfolio</dt>
                    <dd><a href="<?= e($student->getPortfolio()) ?>" target="_blank" rel="noopener"><?= e($student->getPortfolio()) ?> <span class="fiche__externe">↗</span></a></dd>
                </div>
            <?php endif; ?>

            <?php if ($student->getCv()): ?>
                <div class="fiche__info">
                    <dt>CV</dt>
                    <dd><a href="<?= e($student->getCv()) ?>" target="_blank">Télécharger le CV (PDF) <span class="fiche__externe">↗</span></a></dd>
                </div>
            <?php endif; ?>
        </dl>
    </div>
</section>

<section class="projets">
    <h2 class="apparition">Projets</h2>

    <?php if ($projets === []): ?>
        <p class="texte-gris">Aucun projet pour l'instant.</p>
    <?php else: ?>
        <div class="projets__grille">
            <?php foreach ($projets as $p): ?>
                <figure class="projets__projet apparition">
                    <div class="projets__image cadre-photo cadre-photo--<?= e($student->getSpecialite()) ?>">
                        <img src="<?= e($p->getImage()) ?>" alt="<?= e($p->getTitre()) ?>">
                    </div>
                    <figcaption class="projets__titre"><?= e($p->getTitre()) ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>