<section class="wizard">
    <p class="wizard__etape">3 / 3</p>
    <h1>Vos profils correspondants</h1>

    <p class="texte-gris">
        Nous avons trouvé
        <strong class="wizard__nombre"><?= e((string) $nombreProfils) ?></strong>
        profil(s) correspondant à votre recherche.
    </p>

    <div class="wizard__nav">
        <form method="POST" action="?url=wizard-retour-disponibilite">
            <button type="submit" class="btn-lien">← Retour</button>
        </form>

        <a href="?url=galerie" class="btn btn--noir">Voir tous les profils <span class="fleche">→</span></a>
    </div>
</section>