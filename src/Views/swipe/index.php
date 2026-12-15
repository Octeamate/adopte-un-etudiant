<section class="decouvrir">
    <div class="decouvrir__haut">
        <nav class="onglets">
            <a href="?url=decouvrir" class="onglets__lien" <?= $specialite === null ? 'aria-current="page"' : '' ?>>Tout</a>
            <?php foreach ($onglets as $val => $texte): ?>
                <a href="?url=decouvrir&specialite=<?= $val ?>" class="onglets__lien" <?= $specialite === $val ? 'aria-current="page"' : '' ?>><?= $texte ?></a>
            <?php endforeach; ?>
        </nav>

        <a href="?url=selection" class="decouvrir__selection">Ma sélection (<?= $nbAdoptes ?>)</a>
    </div>

    <?php if ($student === null): ?>

        <div class="decouvrir__fin">
            <p class="decouvrir__fin-titre">Tu as vu tous les profils<?= $specialite !== null ? ' de cette spécialité' : '' ?>.</p>

            <form method="post" action="?url=recommencer<?= $specialite ? '&specialite=' . $specialite : '' ?>">
                <button type="submit" class="btn btn--contour">Revoir les profils passés</button>
            </form>
        </div>

    <?php else: ?>

        <article id="carte" class="carte-swipe carte-swipe--<?= e($student->getSpecialite()) ?>" data-prenom="<?= e($student->getPrenom()) ?>">
            <?php if ($student->getPhoto()): ?>
                <img src="<?= e($student->getPhoto()) ?>" alt="Photo de <?= e($student->getPrenom()) ?>" class="carte-swipe__photo" draggable="false">
            <?php endif; ?>

            <span class="carte-swipe__tampon carte-swipe__tampon--oui">ADOPTÉ</span>
            <span class="carte-swipe__tampon carte-swipe__tampon--non">PASSÉ</span>

            <div class="carte-swipe__infos">
                <h2 class="carte-swipe__prenom"><?= e($student->getPrenom()) ?></h2>
                <p class="tag tag--blanc tag--<?= e($student->getSpecialite()) ?>">
                    <?= e($student->getSpecialiteLabel()) ?>
                    <?php if ($student->getNiveau()): ?> · <?= e($student->getNiveau()) ?><?php endif; ?>
                </p>
                <p class="carte-swipe__contrat"><?= e($student->getContratLabel()) ?></p>
            </div>
        </article>

        <form method="post" action="?url=decouvrir<?= $specialite ? '&specialite=' . $specialite : '' ?>" id="choix-form" class="decouvrir__boutons">
            <input type="hidden" name="student_id" value="<?= $student->getId() ?>">
            <button type="submit" name="choix" value="passer" class="btn btn--contour">Passer</button>
            <button type="submit" name="choix" value="adopter" class="btn btn--rose">Adopter</button>
        </form>

        <a href="?url=etudiant&id=<?= $student->getId() ?>" class="decouvrir__fiche">Voir la fiche</a>

        <script src="js/swipe.js"></script>

    <?php endif; ?>
</section>