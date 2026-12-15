<?php
$besoins = [
    'creation' => [
        'titre' => 'Créa',
        'description' => 'Créer des visuels'
    ],
    'dev' => [
        'titre' => 'Dev',
        'description' => 'Refaire notre site'
    ],
    'marketing' => [
        'titre' => 'Market',
        'description' => 'Booster nos réseaux'
    ],
    'complet' => [
        'titre' => 'Créa · Dev · Market',
        'description' => 'Un projet complet'
    ]
];
?>

<section class="wizard">
    <p class="wizard__etape">1 / 3</p>
    <h1>Quel est votre besoin ?</h1>

    <form method="POST" action="?url=wizard">
        <div class="besoins">
            <?php foreach ($besoins as $valeur => $besoin): ?>
                <label class="besoin besoin--<?= e($valeur) ?>">
                    <input type="radio" name="besoin" value="<?= e($valeur) ?>" class="besoin__case" required>
                    <span class="besoin__visuel"><span class="besoin__coche">✓</span></span>
                    <strong class="besoin__titre"><?= e($besoin['description']) ?></strong>
                    <span class="tag tag--<?= e($valeur) ?>"><?= e($besoin['titre']) ?></span>
                </label>
            <?php endforeach; ?>
        </div>

        <div class="wizard__nav">
            <button type="submit" class="btn btn--noir">Continuer <span class="fleche">→</span></button>
        </div>
    </form>
</section>