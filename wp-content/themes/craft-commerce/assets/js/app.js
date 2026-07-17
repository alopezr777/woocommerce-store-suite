(function () {
    'use strict';

    const toggle = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('.primary-navigation');

    if (!toggle || !navigation) {
        return;
    }

    const label = toggle.querySelector('.screen-reader-text');

    function setMenu(open) {
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        navigation.classList.toggle('is-open', open);
        document.body.classList.toggle('menu-open', open);

        if (label && window.craftCommerce) {
            label.textContent = open ? window.craftCommerce.closeMenu : window.craftCommerce.openMenu;
        }
    }

    toggle.addEventListener('click', function () {
        setMenu(toggle.getAttribute('aria-expanded') !== 'true');
    });

    navigation.addEventListener('click', function (event) {
        if (event.target.closest('a')) {
            setMenu(false);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            setMenu(false);
            toggle.focus();
        }
    });

    window.matchMedia('(min-width: 960px)').addEventListener('change', function (event) {
        if (event.matches) {
            setMenu(false);
        }
    });
})();
