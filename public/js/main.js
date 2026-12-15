const animationsReduites = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const observateur = new IntersectionObserver((entrees) => {
    entrees.forEach((entree) => {
        if (entree.isIntersecting) {
            entree.target.classList.add('est-visible');
            observateur.unobserve(entree.target);
        }
    });
}, { threshold: 0.12 });

document.querySelectorAll('.apparition').forEach((element, index) => {
    element.style.setProperty('--rang', Math.min(index, 10));
    observateur.observe(element);
});

document.querySelectorAll('.cadre-photo').forEach((cadre) => {
    observateur.observe(cadre);
});

const header = document.querySelector('.header');

window.addEventListener('scroll', () => {
    header.classList.toggle('header--defile', window.scrollY > 10);
}, { passive: true });

const burger = document.querySelector('.header__burger');

function ouvrirMenu(ouvert) {
    document.body.classList.toggle('menu-ouvert', ouvert);
    burger.setAttribute('aria-expanded', ouvert);
    burger.setAttribute('aria-label', ouvert ? 'Fermer le menu' : 'Ouvrir le menu');
}

burger.addEventListener('click', () => {
    ouvrirMenu(!document.body.classList.contains('menu-ouvert'));
});

document.addEventListener('pointerdown', (event) => {
    const bouton = event.target.closest('.btn');
    if (!bouton || animationsReduites) return;

    const rect = bouton.getBoundingClientRect();
    const taille = Math.max(rect.width, rect.height);
    const onde = document.createElement('span');

    onde.className = 'onde';
    onde.style.width = taille + 'px';
    onde.style.height = taille + 'px';
    onde.style.left = (event.clientX - rect.left - taille / 2) + 'px';
    onde.style.top = (event.clientY - rect.top - taille / 2) + 'px';

    bouton.appendChild(onde);
    setTimeout(() => onde.remove(), 650);
});

function confettis(x, y) {
    if (animationsReduites) return;

    const couleurs = ['#E02A88', '#1C4E6D', '#50B9A8'];

    for (let i = 0; i < 26; i++) {
        const confetti = document.createElement('i');
        confetti.className = 'confetti';
        confetti.style.background = couleurs[i % 3];
        confetti.style.left = x + 'px';
        confetti.style.top = y + 'px';
        document.body.appendChild(confetti);

        const angle = Math.random() * Math.PI * 2;
        const distance = 60 + Math.random() * 120;

        confetti.animate([
            { transform: 'translate(-50%, -50%) rotate(0)', opacity: 1 },
            {
                transform: `translate(${Math.cos(angle) * distance}px, ${Math.sin(angle) * distance - 40}px) rotate(${Math.random() * 540}deg)`,
                opacity: 0
            }
        ], {
            duration: 900 + Math.random() * 400,
            easing: 'cubic-bezier(.16, 1, .3, 1)'
        }).onfinish = () => confetti.remove();
    }
}

function notifier(message) {
    sessionStorage.setItem('notification', message);
}

const messageEnAttente = sessionStorage.getItem('notification');

if (messageEnAttente) {
    sessionStorage.removeItem('notification');

    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.setAttribute('role', 'status');
    toast.textContent = messageEnAttente;
    document.body.appendChild(toast);

    setTimeout(() => toast.classList.add('toast--visible'), 50);
    setTimeout(() => toast.classList.remove('toast--visible'), 3200);
}

document.querySelectorAll('.js-adopter').forEach((formulaire) => {
    formulaire.addEventListener('submit', (event) => {
        event.preventDefault();

        const rect = formulaire.querySelector('button').getBoundingClientRect();
        confettis(rect.left + rect.width / 2, rect.top + rect.height / 2);
        notifier(formulaire.dataset.message);

        setTimeout(() => formulaire.submit(), 500);
    });
});

document.querySelectorAll('.formulaire, .inscription').forEach((formulaire) => {
    formulaire.addEventListener('submit', (event) => {
        if (event.submitter) {
            event.submitter.classList.add('btn--chargement');
        }
    });
});

document.querySelectorAll('input[type="file"][data-apercu]').forEach((champ) => {
    champ.addEventListener('change', () => {
        const fichier = champ.files[0];
        if (!fichier) return;

        const image = document.querySelector(champ.dataset.apercu);
        image.src = URL.createObjectURL(fichier);
        image.hidden = false;
    });
});

document.querySelectorAll('.js-envoi-auto').forEach((caseACocher) => {
    caseACocher.addEventListener('change', () => {
        setTimeout(() => caseACocher.form.submit(), 300);
    });
});

const modale = document.querySelector('#modale');

if (modale) {
    const image = modale.querySelector('.modale__image img');
    const cadre = modale.querySelector('.modale__image');
    const titre = modale.querySelector('.modale__titre');
    const auteur = modale.querySelector('.modale__auteur');
    const lien = modale.querySelector('.modale__lien');
    const boutonFermer = modale.querySelector('.modale__fermer');

    function ouvrirProjet(tuile) {
        image.src = tuile.dataset.image;
        image.alt = tuile.dataset.titre;
        titre.textContent = tuile.dataset.titre;
        auteur.textContent = tuile.dataset.auteur;
        auteur.className = 'tag modale__auteur tag--' + tuile.dataset.specialite;
        cadre.className = 'modale__image cadre-photo est-visible cadre-photo--' + tuile.dataset.specialite;
        lien.href = tuile.href;

        modale.classList.add('modale--ouverte');
        modale.setAttribute('aria-hidden', 'false');
        boutonFermer.focus();
    }

    function fermerProjet() {
        modale.classList.remove('modale--ouverte');
        modale.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('.js-projet').forEach((tuile) => {
        tuile.addEventListener('click', (event) => {
            event.preventDefault();
            ouvrirProjet(tuile);
        });
    });

    modale.addEventListener('click', (event) => {
        if (event.target === modale || event.target.closest('.modale__fermer')) {
            fermerProjet();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') fermerProjet();
    });
}

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') ouvrirMenu(false);
});