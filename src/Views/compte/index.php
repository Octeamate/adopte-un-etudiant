<section class="compte">
    <aside class="compte__identite apparition">
        <a href="?url=etudiant&id=<?= $student->getId() ?>" class="compte__photo cadre-photo cadre-photo--<?= e($student->getSpecialite()) ?>">
            <?php if ($student->getPhoto()): ?>
                <img src="<?= e($student->getPhoto()) ?>" alt="Ma photo">
            <?php endif; ?>
        </a>
        <h2 class="compte__nom"><?= e($student->getNomComplet()) ?></h2>
        <span class="tag tag--<?= e($student->getSpecialite()) ?> compte__tag"><?= e($student->getSpecialiteLabel()) ?></span>
    </aside>

    <div>
        <h1 class="compte__titre apparition">Mon compte</h1>

        <form method="post" action="?url=visibilite" class="ligne apparition">
            <label class="interrupteur">
                Profil visible par les entreprises
                <input type="checkbox" class="interrupteur__case js-envoi-auto" <?= $student->getVisible() ? 'checked' : '' ?>>
                <span class="interrupteur__bouton"></span>
            </label>
            <noscript><button type="submit" class="btn-lien">Changer</button></noscript>
        </form>

        <a href="?url=etudiant&id=<?= $student->getId() ?>" class="ligne ligne--lien apparition">Voir mon profil public <span class="ligne__chevron">›</span></a>
        <a href="?url=fiche" class="ligne ligne--lien apparition">Ma fiche <span class="ligne__chevron">›</span></a>
        <a href="?url=projets" class="ligne ligne--lien apparition">Mes projets <span class="ligne__chevron">›</span></a>

        <form method="post" action="?url=logout" class="compte-deconnexion apparition">
            <button type="submit" class="btn-lien">Se déconnecter</button>
        </form>
    </div>
</section>