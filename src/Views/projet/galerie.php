<h1 class="apparition">Galerie</h1>

<nav class="filtres apparition">
    <div class="filtres__groupe">
        <p class="filtres__titre">Spécialité</p>
        <div class="onglets onglets--petit">
            <a href="<?= e($filtres['specialite']['tout']) ?>" class="onglets__lien" <?= $filtresActifs['specialite'] === null ? 'aria-current="page"' : '' ?>>Tout</a>
            <a href="<?= e($filtres['specialite']['creation']) ?>" class="onglets__lien" <?= $filtresActifs['specialite'] === 'creation' ? 'aria-current="page"' : '' ?>>Créa</a>
            <a href="<?= e($filtres['specialite']['dev']) ?>" class="onglets__lien" <?= $filtresActifs['specialite'] === 'dev' ? 'aria-current="page"' : '' ?>>Dev</a>
            <a href="<?= e($filtres['specialite']['marketing']) ?>" class="onglets__lien" <?= $filtresActifs['specialite'] === 'marketing' ? 'aria-current="page"' : '' ?>>Market</a>
        </div>
    </div>

    <div class="filtres__groupe">
        <p class="filtres__titre">Contrat</p>
        <div class="onglets onglets--petit">
            <a href="<?= e($filtres['contrat']['tout']) ?>" class="onglets__lien" <?= $filtresActifs['contrat'] === null ? 'aria-current="page"' : '' ?>>Tous</a>
            <a href="<?= e($filtres['contrat']['stage']) ?>" class="onglets__lien" <?= $filtresActifs['contrat'] === 'stage' ? 'aria-current="page"' : '' ?>>Stagiaire</a>
            <a href="<?= e($filtres['contrat']['alternance']) ?>" class="onglets__lien" <?= $filtresActifs['contrat'] === 'alternance' ? 'aria-current="page"' : '' ?>>Alternant</a>
        </div>
    </div>

    <div class="filtres__groupe">
        <p class="filtres__titre">Niveau</p>
        <div class="onglets onglets--petit">
            <a href="<?= e($filtres['niveau']['tout']) ?>" class="onglets__lien" <?= $filtresActifs['niveau'] === null ? 'aria-current="page"' : '' ?>>Tous</a>
            <a href="<?= e($filtres['niveau']['B1']) ?>" class="onglets__lien" <?= $filtresActifs['niveau'] === 'B1' ? 'aria-current="page"' : '' ?>>B1</a>
            <a href="<?= e($filtres['niveau']['B2']) ?>" class="onglets__lien" <?= $filtresActifs['niveau'] === 'B2' ? 'aria-current="page"' : '' ?>>B2</a>
        </div>
    </div>
</nav>

<?php if (empty($projets)) : ?>
    <p class="galerie__vide">Aucun projet à afficher pour le moment.</p>
<?php else : ?>
    <div class="galerie">
        <?php foreach ($projets as $projet) : ?>
            <a href="?url=etudiant&id=<?= $projet->getStudentId() ?>" class="tuile apparition js-projet"
                data-titre="<?= e($projet->getTitre()) ?>"
                data-auteur="<?= e($projet->getPrenom() . ' ' . $projet->getNom()) ?>"
                data-image="<?= e($projet->getImage()) ?>"
                data-specialite="<?= e($projet->getSpecialite()) ?>">
                <span class="tuile__image cadre-photo cadre-photo--<?= e($projet->getSpecialite()) ?>">
                    <img src="<?= e($projet->getImage()) ?>" alt="<?= e($projet->getTitre()) ?>">
                    <span class="tuile__voir">Voir le projet ↗</span>
                </span>
                <span class="tuile__legende">
                    <span class="tuile__titre"><?= e($projet->getTitre()) ?></span>
                    <span class="tuile__auteur"><?= e($projet->getPrenom()) ?></span>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="modale" id="modale" aria-hidden="true">
    <div class="modale__boite" role="dialog" aria-modal="true" aria-label="Projet">
        <button type="button" class="modale__fermer" aria-label="Fermer">×</button>
        <div class="modale__image cadre-photo est-visible"><img src="" alt=""></div>
        <div class="modale__texte">
            <p class="modale__titre"></p>
            <span class="tag modale__auteur"></span>
            <a href="#" class="btn btn--contour btn--petit modale__lien">Voir la fiche</a>
        </div>
    </div>
</div>