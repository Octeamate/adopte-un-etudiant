const carte = document.querySelector('#carte');
const formulaire = document.querySelector('#choix-form');

if (carte && formulaire) {
    const SEUIL = 110;
    const tamponOui = carte.querySelector('.carte-swipe__tampon--oui');
    const tamponNon = carte.querySelector('.carte-swipe__tampon--non');

    let departX = 0;
    let departY = 0;
    let distance = 0;
    let glisse = false;
    let envoye = false;

    function choisir(choix) {
        if (envoye) return;
        envoye = true;

        const sens = choix === 'adopter' ? 1 : -1;

        carte.classList.add('carte-swipe--partie');
        carte.style.transform = `translate(${sens * 130}%, -6%) rotate(${sens * 24}deg)`;
        (sens > 0 ? tamponOui : tamponNon).style.opacity = 1;

        if (sens > 0) {
            const bouton = formulaire.querySelector('button[value="adopter"]').getBoundingClientRect();
            confettis(bouton.left + bouton.width / 2, bouton.top + bouton.height / 2);
            notifier(carte.dataset.prenom + ' ajouté·e à ta sélection.');
        }

        const champ = document.createElement('input');
        champ.type = 'hidden';
        champ.name = 'choix';
        champ.value = choix;
        formulaire.appendChild(champ);

        setTimeout(() => formulaire.submit(), 450);
    }

    formulaire.addEventListener('submit', (event) => {
        event.preventDefault();
        choisir(event.submitter ? event.submitter.value : 'passer');
    });

    carte.addEventListener('pointerdown', (event) => {
        if (envoye) return;
        glisse = true;
        departX = event.clientX;
        departY = event.clientY;
        distance = 0;
        carte.setPointerCapture(event.pointerId);
        carte.style.transition = 'none';
    });

    carte.addEventListener('pointermove', (event) => {
        if (!glisse) return;
        distance = event.clientX - departX;
        const hauteur = (event.clientY - departY) * 0.4;

        carte.style.transform = `translate(${distance}px, ${hauteur}px) rotate(${distance / 16}deg)`;

        tamponOui.style.opacity = Math.max(0, distance / 120);
        tamponNon.style.opacity = Math.max(0, -distance / 120);
    });

    function lacher() {
        if (!glisse) return;
        glisse = false;
        carte.style.transition = '';

        if (distance > SEUIL) {
            choisir('adopter');
        } else if (distance < -SEUIL) {
            choisir('passer');
        } else {
            carte.style.transition = 'transform .5s cubic-bezier(.16, 1, .3, 1)';
            carte.style.transform = '';
            tamponOui.style.opacity = 0;
            tamponNon.style.opacity = 0;
        }
    }

    carte.addEventListener('pointerup', lacher);
    carte.addEventListener('pointercancel', lacher);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowRight') choisir('adopter');
        if (event.key === 'ArrowLeft') choisir('passer');
    });
}