<section class="wizard">
    <p class="wizard__etape">3 / 3</p>
    <h1>Vos profils correspondants</h1>

    <p class="texte-gris">
        Nous avons trouvé
        <strong class="wizard__nombre"><?= count($profils) ?></strong>
        profil(s) correspondant à votre recherche.
    </p>

    <?php if ($profils !== []): ?>
        <div class="resultats">
            <?php foreach ($profils as $profil): ?>
                <a href="?url=etudiant&id=<?= $profil->getId() ?>" class="resultat apparition">
                    <span class="resultat__photo cadre-photo cadre-photo--<?= e($profil->getSpecialite()) ?>">
                        <?php if ($profil->getPhoto()): ?>
                            <img src="<?= e($profil->getPhoto()) ?>" alt="Photo de <?= e($profil->getPrenom()) ?>">
                        <?php endif; ?>
                    </span>
                    <span class="resultat__nom"><?= e($profil->getPrenom()) ?></span>
                    <span class="tag tag--<?= e($profil->getSpecialite()) ?>"><?= e($profil->getSpecialiteLabel()) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="wizard__nav">
        <form method="POST" action="?url=wizard-retour-disponibilite">
            <button type="submit" class="btn-lien">← Retour</button>
        </form>

        <a href="?url=galerie" class="btn btn--noir">Voir la galerie <span class="fleche">→</span></a>
    </div>
</section>