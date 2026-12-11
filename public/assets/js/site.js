// Menu mobile : ouverture/fermeture du menu principal.
(function () {
    var toggle = document.querySelector('.nav-toggle');
    var nav = document.getElementById('menu-principal');
    if (!toggle || !nav) return;

    function setOpen(open) {
        nav.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    toggle.addEventListener('click', function () {
        setOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });

    // Fermer après un clic sur un lien (utile pour l'ancre #services) ou avec Échap.
    nav.addEventListener('click', function (event) {
        if (event.target.closest('a')) setOpen(false);
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') setOpen(false);
    });
})();

// Formulaire de devis : en cas d'erreur, placer le focus sur le message pour le signaler immédiatement.
(function () {
    var alert = document.getElementById('form-alert');
    if (alert) alert.focus();
})();

// Avis clients : défilement avec les flèches (une carte à la fois), flèches grisées aux extrémités.
document.querySelectorAll('[data-carousel]').forEach(function (box) {
    var list = box.querySelector('.avis-list');
    var prev = box.querySelector('.avis-prev');
    var next = box.querySelector('.avis-next');
    function update() {
        prev.disabled = list.scrollLeft <= 2;
        next.disabled = list.scrollLeft + list.clientWidth >= list.scrollWidth - 2;
    }
    box.addEventListener('click', function (event) {
        var button = event.target.closest('.avis-arrow');
        if (!button) return;
        var card = list.querySelector('li');
        var step = card ? card.getBoundingClientRect().width + 20 : list.clientWidth;
        list.scrollBy({ left: step * parseInt(button.getAttribute('data-dir'), 10), behavior: 'smooth' });
    });
    list.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();
});

