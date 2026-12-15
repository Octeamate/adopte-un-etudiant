<section>
    <div>
        <h1>Galerie de projets</h1>
    </div>

    <nav>
        <div>
            <p>Spécialité</p>
            <a href="<?= e($filtres['specialite']['tout']) ?>">Tout</a>
            <a href="<?= e($filtres['specialite']['creation']) ?>">Créa</a>
            <a href="<?= e($filtres['specialite']['dev']) ?>">Dev</a>
            <a href="<?= e($filtres['specialite']['marketing']) ?>">Marketing</a>
        </div>

        <div>
            <p>Contrat</p>
            <a href="<?= e($filtres['contrat']['tout']) ?>">Tous</a>
            <a href="<?= e($filtres['contrat']['stage']) ?>">Stagiaire</a>
            <a href="<?= e($filtres['contrat']['alternance']) ?>">Alternant</a>
        </div>

        <div>
            <p>Niveau</p>
            <a href="<?= e($filtres['niveau']['tout']) ?>">Tous</a>
            <a href="<?= e($filtres['niveau']['B1']) ?>">B1</a>
            <a href="<?= e($filtres['niveau']['B2']) ?>">B2</a>
            <a href="<?= e($filtres['niveau']['B3']) ?>">B3</a>
        </div>

    </nav>


    <div>
        <?php if (empty($projets)) : ?>
            <p>Aucun projet à afficher pour le moment.</p>
        <?php else : ?>
            <?php foreach ($projets as $projet) : ?>
                <article>
                    <img src="<?= e($projet->getImage()) ?>" alt="<?= e($projet->getTitre()) ?>">

                    <div>
                        <h2>
                            <a href="?url=etudiant&id=<?= $projet->getStudentId() ?>"><?= e($projet->getTitre()) ?></a>
                        </h2>

                        <p>
                            <?= e($projet->getPrenom()) ?>
                            <?= e($projet->getNom()) ?>
                        </p>
                    </div>

                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</section>