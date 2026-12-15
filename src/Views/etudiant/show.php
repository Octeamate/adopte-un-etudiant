<?php if ($proprietaire): ?>
    <p>
        C'est ta fiche publique, telle que la voient les entreprises.
        <a href="?url=fiche">Modifier ma fiche</a>
    </p>
    <?php if (!$student->getVisible()): ?>
        <p><strong>Ton profil est masqué : les visiteurs ne peuvent pas le voir.</strong></p>
    <?php endif; ?>
<?php endif; ?>

<?php if ($student->getPhoto()): ?>
    <img src="<?= e($student->getPhoto()) ?>" alt="Photo de <?= e($student->getPrenom()) ?>" width="300">
<?php endif; ?>

<h1><?= e($student->getNomComplet()) ?></h1>

<p>
    <?= e($student->getSpecialiteLabel()) ?>
    <?php if ($student->getNiveau()): ?> · <?= e($student->getNiveau()) ?><?php endif; ?>
        <?php if ($student->getVille()): ?> · <?= e($student->getVille()) ?><?php endif; ?>
</p>
<p>Recherche : <?= e($student->getContratLabel()) ?></p>

<?php if ($student->getDescription()): ?>
    <p><?= e($student->getDescription()) ?></p>
<?php endif; ?>

<?php if ($adopte): ?>
    <p><strong>Adopté ✓</strong> <a href="?url=selection">Voir ma sélection</a></p>
<?php else: ?>
    <form method="post" action="?url=adopter" style="display:inline">
        <input type="hidden" name="student_id" value="<?= $student->getId() ?>">
        <button type="submit">Adopter</button>
    </form>
<?php endif; ?>

<a href="mailto:<?= e($student->getEmail()) ?>">Contacter</a>   

<dl>
    <?php if ($student->getOutils()): ?>
        <dt>Outils</dt>
        <dd><?= e($student->getOutils()) ?></dd>
    <?php endif; ?>

    <?php if ($student->getCompetences()): ?>
        <dt>Compétences</dt>
        <dd><?= e($student->getCompetences()) ?></dd>
    <?php endif; ?>

    <?php if ($student->getPortfolio()): ?>
        <dt>Portfolio</dt>
        <dd><a href="<?= e($student->getPortfolio()) ?>" target="_blank" rel="noopener"><?= e($student->getPortfolio()) ?> ↗</a></dd>
    <?php endif; ?>

    <?php if ($student->getCv()): ?>
        <dt>CV</dt>
        <dd><a href="<?= e($student->getCv()) ?>" target="_blank">Télécharger le CV (PDF)</a></dd>
    <?php endif; ?>
</dl>

<h2>Projets</h2>

<?php if ($projets === []): ?>
    <p>Aucun projet pour l'instant.</p>
<?php else: ?>
    <?php foreach ($projets as $p): ?>
        <figure>
            <img src="<?= e($p->getImage()) ?>" alt="<?= e($p->getTitre()) ?>" width="250">
            <figcaption><?= e($p->getTitre()) ?></figcaption>
        </figure>
    <?php endforeach; ?>
<?php endif; ?>