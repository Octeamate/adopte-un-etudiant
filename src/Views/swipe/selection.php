<p><a href="?url=decouvrir">← Découvrir</a></p>
<?php if ($students === []): ?>
    <p>Tu n'as encore adopté aucun profil.</p>
<?php else: ?>
    <ul>
        <?php foreach ($students as $s): ?>
            <li>
                <a href="?url=etudiant&id=<?= $s->getId() ?>"><?= e($s->getNomComplet()) ?></a>
                – <?= e($s->getSpecialiteLabel()) ?>, <?= e($s->getContratLabel()) ?>

                <form method="post" action="?url=retirer" style="display:inline">
                    <input type="hidden" name="student_id" value="<?= $s->getId() ?>">
                    <button type="submit">Retirer</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>