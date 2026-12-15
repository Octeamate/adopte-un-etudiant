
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
        'titre' => 'Créa Dev Market',
        'description' => 'Un projet complet'
    ]
];
?>

<h1>Quel est votre besoin ?</h1>

<form method="POST" action="?url=wizard">
    <?php foreach ($besoins as $valeur => $besoin): ?>
        <label>
            <input
                type="radio"
                name="besoin"
                value="<?= e($valeur) ?>"
                required
            >
            <strong><?= e($besoin['titre']) ?></strong>
            <span><?= e($besoin['description']) ?></span>
        </label>
    <?php endforeach; ?>

    <button type="submit">Continuer</button>
</form>