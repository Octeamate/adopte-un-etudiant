<a href="?url=decouvrir" class="lien-retour">← Découvrir</a>

<h1 class="apparition">Ma sélection</h1>

<?php if ($students === []): ?>
    <p class="texte-gris">Tu n'as encore adopté aucun profil.</p>
    <a href="?url=decouvrir" class="btn btn--noir">Découvrir les talents <span class="fleche">→</span></a>
<?php else: ?>
    <div class="selection">
        <?php foreach ($students as $s): ?>
            <div class="selection__ligne apparition">
                <a href="?url=etudiant&id=<?= $s->getId() ?>" class="selection__photo cadre-photo cadre-photo--<?= e($s->getSpecialite()) ?>">
                    <?php if ($s->getPhoto()): ?>
                        <img src="<?= e($s->getPhoto()) ?>" alt="">
                    <?php endif; ?>
                </a>

                <div>
                    <a href="?url=etudiant&id=<?= $s->getId() ?>" class="selection__nom"><?= e($s->getNomComplet()) ?></a>
                    <div class="selection__infos">
                        <span class="tag tag--<?= e($s->getSpecialite()) ?>"><?= e($s->getSpecialiteLabel()) ?></span>
                        <span><?= e($s->getContratLabel()) ?></span>
                    </div>
                </div>

                <form method="post" action="?url=retirer" class="selection__form">
                    <input type="hidden" name="student_id" value="<?= $s->getId() ?>">
                    <button type="submit" class="btn-lien">Retirer</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>