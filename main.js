document.addEventListener('DOMContentLoaded', function () {

    // === THÈME ===
    // Le thème initial est appliqué dans inc/header.php avant le rendu.
    const themeToggle = document.querySelector('.theme-toggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            document.body.classList.toggle('light-theme');
            document.body.classList.toggle('dark-theme');
            const sombre = document.body.classList.contains('dark-theme');
            try { localStorage.setItem('theme', sombre ? 'dark' : 'light'); } catch (e) {}
            const favicon = document.getElementById('favicon');
            if (favicon) favicon.href = sombre ? favicon.dataset.sombre : favicon.dataset.clair;
        });
    }

    // === MENU MOBILE ===
    const menuToggle = document.querySelector('.mobile-menu-toggle');
    const mainNav = document.querySelector('.main-nav');
    if (menuToggle && mainNav) {
        const setOpen = (open) => {
            mainNav.classList.toggle('active', open);
            menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        };
        menuToggle.addEventListener('click', () => setOpen(!mainNav.classList.contains('active')));
        mainNav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => setOpen(false)));
    }

    // === FOND IA : PARTICULES ===
    const canvas = document.getElementById('particles-canvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');

        // Brave bloque le canvas (anti-fingerprinting) : getContext renvoie null
        // ou getImageData renvoie des pixels brouillés. Dans ce cas on le masque.
        const canvasBlocked = (() => {
            if (!ctx) return true;
            try {
                ctx.fillStyle = 'rgba(100, 100, 100, 1)';
                ctx.fillRect(0, 0, 1, 1);
                const d = ctx.getImageData(0, 0, 1, 1).data;
                ctx.clearRect(0, 0, 1, 1);
                return !(d[0] > 90 && d[0] < 110 && d[1] > 90 && d[1] < 110 && d[2] > 90 && d[2] < 110 && d[3] === 255);
            } catch (e) {
                return true;
            }
        })();

        if (canvasBlocked) {
            document.body.classList.add('no-canvas');
        } else {
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const LIEN = 130;            // distance max d'un trait entre deux points
            const LIEN2 = LIEN * LIEN;

            // Densité constante : environ un point pour 9 000 px², entre 40 et 150.
            // Un téléphone (390 × 844) en a ~40, un écran 1920 × 1080 en a 150.
            const nombreDePoints = () => Math.max(40, Math.min(150, Math.round(window.innerWidth * window.innerHeight / 9000)));

            const nouveauPoint = () => {
                const p = {};
                p.reset = () => {
                    p.x = Math.random() * canvas.width;
                    p.y = Math.random() * canvas.height;
                    p.size = Math.random() * 2 + 0.5;
                    p.vx = (Math.random() - 0.5) * 0.35;
                    p.vy = (Math.random() - 0.5) * 0.35;
                    p.opacity = Math.random() * 0.5 + 0.1;
                };
                p.reset();
                return p;
            };

            let particles = [];
            const resize = () => {
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;
                const n = nombreDePoints();
                while (particles.length < n) particles.push(nouveauPoint());
                particles.length = n;
            };
            resize();
            window.addEventListener('resize', resize);

            // La couleur ne change qu'avec le thème : on la lit une fois, puis au changement de thème.
            let rgb = '';
            const lireCouleur = () => { rgb = getComputedStyle(document.body).getPropertyValue('--particle').trim() || '79, 70, 229'; };
            lireCouleur();
            new MutationObserver(() => { lireCouleur(); if (reduceMotion || !enCours) dessiner(); })
                .observe(document.body, { attributes: true, attributeFilter: ['class'] });

            const dessiner = () => {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                for (const p of particles) {
                    ctx.fillStyle = `rgba(${rgb}, ${p.opacity})`;
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
                    ctx.fill();
                }
                ctx.lineWidth = 0.6;
                for (let i = 0; i < particles.length; i++) {
                    const a = particles[i];
                    for (let j = i + 1; j < particles.length; j++) {
                        const dx = a.x - particles[j].x;
                        if (dx > LIEN || dx < -LIEN) continue;
                        const dy = a.y - particles[j].y;
                        const d2 = dx * dx + dy * dy;
                        if (d2 < LIEN2) {
                            ctx.strokeStyle = `rgba(${rgb}, ${0.13 * (1 - Math.sqrt(d2) / LIEN)})`;
                            ctx.beginPath();
                            ctx.moveTo(a.x, a.y);
                            ctx.lineTo(particles[j].x, particles[j].y);
                            ctx.stroke();
                        }
                    }
                }
            };

            // Animation en pause quand l'onglet est caché (aucun calcul en arrière-plan).
            let enCours = false;
            const frame = () => {
                if (document.hidden) { enCours = false; return; }
                for (const p of particles) {
                    p.x += p.vx;
                    p.y += p.vy;
                    if (p.x < 0 || p.x > canvas.width || p.y < 0 || p.y > canvas.height) p.reset();
                }
                dessiner();
                requestAnimationFrame(frame);
            };
            const demarrer = () => { if (!enCours && !document.hidden) { enCours = true; requestAnimationFrame(frame); } };

            if (reduceMotion) {
                dessiner(); // image fixe
            } else {
                demarrer();
                document.addEventListener('visibilitychange', demarrer);
            }
        }
    }

    // === LIEN ACTIF DANS LA NAVIGATION ===
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.main-nav a');
    if (sections.length && navLinks.length) {
        const update = () => {
            let current = '';
            sections.forEach(section => {
                if (window.scrollY >= section.offsetTop - 160) current = section.id;
            });
            navLinks.forEach(link => {
                link.classList.toggle('active-nav', current !== '' && link.getAttribute('href').endsWith('#' + current));
            });
            document.dispatchEvent(new Event('nav:actif'));
        };
        window.addEventListener('scroll', update, { passive: true });
        update();
    }

    // === PASTILLE DE NAVIGATION (pill morph) ===
    // Une seule pastille suit le survol / focus, puis revient sur le lien actif.
    const nav = document.querySelector('.main-nav');
    if (nav) {
        const pill = document.createElement('span');
        pill.className = 'nav-pill';
        pill.setAttribute('aria-hidden', 'true');
        nav.prepend(pill);
        nav.classList.add('has-pill');
        const links = [...nav.querySelectorAll('a')];
        let survole = null;

        const placer = (cible, instantane) => {
            links.forEach(l => l.classList.toggle('is-pill-target', l === cible));
            if (!cible) { pill.classList.remove('is-visible'); return; }
            const etaitCachee = !pill.classList.contains('is-visible');
            pill.classList.toggle('no-anim', Boolean(instantane || etaitCachee));
            pill.style.width = cible.offsetWidth + 'px';
            pill.style.transform = `translate(${cible.offsetLeft}px, ${cible.offsetTop}px)`;
            void pill.offsetWidth; // fixe la position avant de réactiver la transition
            pill.classList.remove('no-anim');
            pill.classList.add('is-visible');
        };
        const versActif = (instantane) => placer(survole || nav.querySelector('a.active-nav'), instantane);

        links.forEach(link => {
            const cibler = () => { survole = link; placer(link); };
            link.addEventListener('mouseenter', cibler);
            link.addEventListener('focus', cibler);
        });
        nav.addEventListener('mouseleave', () => { survole = null; versActif(); });
        nav.addEventListener('focusout', (e) => {
            if (!nav.contains(e.relatedTarget)) { survole = null; versActif(); }
        });
        document.addEventListener('nav:actif', () => { if (!survole) versActif(); });
        window.addEventListener('resize', () => versActif(true));
        if (document.fonts) document.fonts.ready.then(() => versActif(true));
        versActif(true);
    }
});
