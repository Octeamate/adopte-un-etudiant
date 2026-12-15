const carte = document.querySelector('#carte');
const formulaire = document.querySelector('#choix-form');

if (carte && formulaire) {
    const SEUIL = 120;
    let depart = 0;
    let distance = 0;
    let glisse = false;

    function choisir(choix) {
        const bouton = formulaire.querySelector('button[value="' + choix + '"]');
        const sortie = choix === 'adopter' ? window.innerWidth : -window.innerWidth;

        carte.style.transition = 'transform 0.3s';
        carte.style.transform = 'translateX(' + sortie + 'px) rotate(' + sortie / 20 + 'deg)';

        setTimeout(() => formulaire.requestSubmit(bouton), 250);
    }

    carte.addEventListener('pointerdown', (event) => {
        if (event.target.closest('a, button')) return;
        glisse = true;
        depart = event.clientX;
        distance = 0;
        carte.setPointerCapture(event.pointerId);
        carte.style.transition = 'none';
    });

    carte.addEventListener('pointermove', (event) => {
        if (!glisse) return;
        distance = event.clientX - depart;
        carte.style.transform = 'translateX(' + distance + 'px) rotate(' + distance / 15 + 'deg)';
    });

    function lacher() {
        if (!glisse) return;
        glisse = false;

        if (distance > SEUIL) {
            choisir('adopter');
        } else if (distance < -SEUIL) {
            choisir('passer');
        } else {
            carte.style.transition = 'transform 0.3s';
            carte.style.transform = '';
        }
    }

    carte.addEventListener('pointerup', lacher);
    carte.addEventListener('pointercancel', lacher);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowRight') choisir('adopter');
        if (event.key === 'ArrowLeft') choisir('passer');
    });
}