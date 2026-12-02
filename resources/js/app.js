

import Alpine from 'alpinejs';

window.Alpine = Alpine;


/**
 * Pages Inscription / Connexion : bascule animée sans rechargement.
 * L'URL (/login ou /register) est mise à jour avec l'API History.
 */
Alpine.data('epAuth', (initialMode = 'register') => ({
    mode: initialMode,
    loading: false,
    urls: {},
    titles: {},

    init() {
        const d = this.$el.dataset;
        this.urls = { login: d.loginUrl, register: d.registerUrl };
        this.titles = { login: d.titleLogin, register: d.titleRegister };

        window.history.replaceState({ epMode: this.mode }, '', window.location.href);

        window.addEventListener('popstate', (event) => {
            const target = event.state && event.state.epMode;
            if (target && target !== this.mode) this.apply(target);
        });

        window.addEventListener('pageshow', () => { this.loading = false; });
    },

    go(target) {
        if (target === this.mode) return;
        this.apply(target);
        window.history.pushState({ epMode: target }, '', this.urls[target]);
    },

    apply(target) {
        this.mode = target;
        this.loading = false;
        document.title = this.titles[target];

        // Place le curseur dans le 1er champ une fois l'animation terminée.
        setTimeout(() => {
            const form = this.$refs[target + 'Form'];
            const first = form && form.querySelector('input:not([type=hidden])');
            if (first) first.focus({ preventScroll: true });
        }, 700);
    },
}));


Alpine.start();
