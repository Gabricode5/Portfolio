document.addEventListener('DOMContentLoaded', function () {

    // === THÈME ===
    // Le thème initial est appliqué dans inc/header.php avant le rendu.
    const themeToggle = document.querySelector('.theme-toggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            document.body.classList.toggle('light-theme');
            document.body.classList.toggle('dark-theme');
            try { localStorage.setItem('theme', document.body.classList.contains('dark-theme') ? 'dark' : 'light'); } catch (e) {}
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
            const resize = () => { canvas.width = window.innerWidth; canvas.height = window.innerHeight; };
            resize();
            window.addEventListener('resize', resize);

            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const particles = Array.from({ length: 150 }, () => {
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
            });

            const frame = () => {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                const rgb = getComputedStyle(document.body).getPropertyValue('--particle').trim() || '79, 70, 229';
                for (const p of particles) {
                    if (!reduceMotion) {
                        p.x += p.vx;
                        p.y += p.vy;
                        if (p.x < 0 || p.x > canvas.width || p.y < 0 || p.y > canvas.height) p.reset();
                    }
                    ctx.fillStyle = `rgba(${rgb}, ${p.opacity})`;
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
                    ctx.fill();
                }
                ctx.lineWidth = 0.6;
                for (let i = 0; i < particles.length; i++) {
                    for (let j = i + 1; j < particles.length; j++) {
                        const dx = particles[i].x - particles[j].x;
                        const dy = particles[i].y - particles[j].y;
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        if (dist < 130) {
                            ctx.strokeStyle = `rgba(${rgb}, ${0.13 * (1 - dist / 130)})`;
                            ctx.beginPath();
                            ctx.moveTo(particles[i].x, particles[i].y);
                            ctx.lineTo(particles[j].x, particles[j].y);
                            ctx.stroke();
                        }
                    }
                }
                if (!reduceMotion) requestAnimationFrame(frame);
            };
            frame();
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
        };
        window.addEventListener('scroll', update, { passive: true });
        update();
    }
});
