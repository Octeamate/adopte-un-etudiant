<section class="wizard">
    <p class="wizard__etape">2 / 3</p>
    <h1>Pour quand ?</h1>

    <form method="POST" action="?url=wizard-disponibilite">

        <fieldset class="groupe wizard__groupe">
            <legend class="wizard__sous-titre">Démarrage</legend>
            <div class="choix-liste">
                <label class="choix">
                    <input type="radio" name="demarrage" value="des_que_possible" class="choix__case" <?= ($demarrage ?? 'des_que_possible') === 'des_que_possible' ? 'checked' : '' ?> required>
                    <span class="choix__texte">Dès que possible</span>
                </label>
                <label class="choix">
                    <input type="radio" name="demarrage" value="dans_un_mois" class="choix__case" <?= ($demarrage ?? '') === 'dans_un_mois' ? 'checked' : '' ?>>
                    <span class="choix__texte">Dans 1 mois</span>
                </label>
                <label class="choix">
                    <input type="radio" name="demarrage" value="rentree" class="choix__case" <?= ($demarrage ?? '') === 'rentree' ? 'checked' : '' ?>>
                    <span class="choix__texte">À la rentrée</span>
                </label>
            </div>
        </fieldset>

        <fieldset class="groupe wizard__groupe">
            <legend class="wizard__sous-titre">Contrat</legend>
            <div class="choix-liste">
                <label class="choix">
                    <input type="radio" name="contrat" value="stage" class="choix__case" <?= ($contrat ?? 'stage') === 'stage' ? 'checked' : '' ?> required>
                    <span class="choix__texte">Stage</span>
                </label>
                <label class="choix">
                    <input type="radio" name="contrat" value="alternance" class="choix__case" <?= ($contrat ?? '') === 'alternance' ? 'checked' : '' ?>>
                    <span class="choix__texte">Alternance</span>
                </label>
            </div>
        </fieldset>

        <div class="wizard__nav">
            <button type="submit" formaction="?url=wizard-retour" formmethod="POST" formnovalidate class="btn-lien">← Retour</button>
            <button type="submit" class="btn btn--noir">Continuer <span class="fleche">→</span></button>
        </div>
    </form>
</section>