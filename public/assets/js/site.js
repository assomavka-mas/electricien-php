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
