const translations = {
    en: {
        nav_home: "HOME",
        nav_events: "EVENTS",
        nav_about: "ABOUT",
        nav_login: "LOGIN",
        hero_title: "IT HUB MAROCAIN",
        hero_subtitle: "The Future of Tech in Morocco. <span class='text-neon'>Live Now.</span>",
        hero_cta: "EXPLORE EVENTS",
        footer_text: "&copy; 2025 IT Hub Marocain. All Systems Operational."
    },
    fr: {
        nav_home: "ACCUEIL",
        nav_events: "ÉVÉNEMENTS",
        nav_about: "À PROPOS",
        nav_login: "CONNEXION",
        hero_title: "IT HUB MAROCAIN",
        hero_subtitle: "Le Futur de la Tech au Maroc. <span class='text-neon'>En Direct.</span>",
        hero_cta: "DÉCOUVRIR",
        footer_text: "&copy; 2025 IT Hub Marocain. Tous les systèmes opérationnels."
    }
};

document.addEventListener('DOMContentLoaded', () => {
    // Language Switcher
    const setLanguage = (lang) => {
        document.querySelectorAll('[data-i18n]').forEach(el => {
            const key = el.getAttribute('data-i18n');
            if (translations[lang][key]) {
                el.innerHTML = translations[lang][key];
            }
        });

        // Update active state
        document.querySelectorAll('.lang-switch').forEach(btn => {
            if (btn.dataset.lang === lang) {
                btn.classList.add('text-white', 'fw-bold');
                btn.classList.remove('text-white-50');
            } else {
                btn.classList.add('text-white-50');
                btn.classList.remove('text-white', 'fw-bold');
            }
        });
        localStorage.setItem('ithub_lang', lang);
    };

    document.querySelectorAll('.lang-switch').forEach(btn => {
        btn.addEventListener('click', (e) => setLanguage(e.target.dataset.lang));
    });

    // Load saved lang
    const savedLang = localStorage.getItem('ithub_lang') || 'en';
    setLanguage(savedLang);

    // Theme Toggle
    const themeToggle = document.getElementById('themeToggle');
    const body = document.body;

    // Check saved theme
    if (localStorage.getItem('ithub_theme') === 'light') {
        body.classList.add('light-mode');
        themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
    }

    themeToggle.addEventListener('click', () => {
        body.classList.toggle('light-mode');
        const isLight = body.classList.contains('light-mode');
        localStorage.setItem('ithub_theme', isLight ? 'light' : 'dark');
        themeToggle.innerHTML = isLight ? '<i class="fas fa-moon"></i>' : '<i class="fas fa-sun"></i>';

        // GSAP Flash Effect on toggle
        gsap.fromTo("body", { backgroundColor: isLight ? "#FFF" : "#050505" }, { backgroundColor: isLight ? "#F0F0F0" : "#050505", duration: 0.5 });
    });
});
