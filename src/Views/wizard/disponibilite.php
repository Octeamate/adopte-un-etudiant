
<h1>Pour quand ?</h1>

<form method="POST" action="?url=wizard-disponibilite">

    <h2>Quand souhaitez-vous démarrer ?</h2>

    <label>
        <input type="radio" name="demarrage" value="des_que_possible" <?= ($demarrage ?? 'des_que_possible') === 'des_que_possible' ? 'checked' : '' ?> required>
        Dès que possible
    </label>

    <label>
        <input type="radio" name="demarrage" value="dans_un_mois" <?= ($demarrage ?? '') === 'dans_un_mois' ? 'checked' : '' ?> >
        Dans 1 mois
    </label>

    <label>
        <input type="radio" name="demarrage" value="rentree"
            <?= ($demarrage ?? '') === 'rentree' ? 'checked' : '' ?> >
        À la rentrée
    </label>

    <h2>Quel type de contrat recherchez-vous ?</h2>

    <label>
        <input type="radio" name="contrat" value="stage" <?= ($contrat ?? 'stage') === 'stage' ? 'checked' : '' ?> required >
        Stage
    </label>

    <label>
        <input type="radio"
            name="contrat" value="alternance" <?= ($contrat ?? '') === 'alternance' ? 'checked' : '' ?> >
        Alternance
    </label>

    <div>
        <button type="submit" formaction="?url=wizard-retour" formmethod="POST">Retour</button>
        <button type="submit">Continuer</button>
    </div>

</form>
