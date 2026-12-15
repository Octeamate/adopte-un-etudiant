
<h1>Vos profils correspondants</h1>

<p>
    Nous avons trouvé
    <strong><?= e((string) $nombreProfils) ?></strong>
    profil(s) correspondant à votre recherche.
</p>

<div>
    <form method="POST" action="?url=wizard-retour-disponibilite">
        <button type="submit">Retour</button>
    </form>

    <form method="GET" action="index.php">
        <input type="hidden" name="url" value="galerie">
        <button type="submit">Voir tous les profils</button>
    </form>
</div>