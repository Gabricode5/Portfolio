document.addEventListener('DOMContentLoaded', function () {

    // === THEME TOGGLE ===
    document.querySelectorAll('.theme-toggle, [data-theme-toggle]').forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            document.body.classList.toggle('light-theme');
            document.body.classList.toggle('dark-theme');
            localStorage.setItem('theme', document.body.classList.contains('dark-theme') ? 'dark' : 'light');
        });
    });
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        document.body.classList.remove('light-theme');
        document.body.classList.add('dark-theme');
    }

    // === CERTIFICATE LIGHTBOX ===
    const certLightbox = document.getElementById('certLightbox');
    const certLightboxImg = document.getElementById('certLightboxImg');
    if (certLightbox && certLightboxImg) {
        const openCertLightbox = (src, alt) => {
            certLightboxImg.src = src;
            certLightboxImg.alt = alt || '';
            certLightbox.classList.add('active');
            certLightbox.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        };
        const closeCertLightbox = () => {
            certLightbox.classList.remove('active');
            certLightbox.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            certLightboxImg.src = '';
        };
        document.querySelectorAll('.cert-link').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const title = this.closest('.certification-card')?.querySelector('h3')?.textContent || '';
                openCertLightbox(this.getAttribute('href'), title);
            });
        });
        certLightbox.addEventListener('click', function (e) {
            if (e.target === certLightbox) closeCertLightbox();
        });
        certLightbox.querySelector('.cert-lightbox-close').addEventListener('click', closeCertLightbox);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && certLightbox.classList.contains('active')) closeCertLightbox();
        });
    }

    // === MOBILE MENU ===
    const mobileMenuToggle = document.createElement('div');
    mobileMenuToggle.classList.add('mobile-menu-toggle');
    mobileMenuToggle.innerHTML = '☰';
    const header = document.querySelector('header');
    const mainNav = document.querySelector('.main-nav');
    if (header && mainNav) {
        header.insertBefore(mobileMenuToggle, mainNav);
        mobileMenuToggle.addEventListener('click', function () {
            mainNav.classList.toggle('active');
            this.innerHTML = mainNav.classList.contains('active') ? '✕' : '☰';
        });
        mainNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 576) {
                    mainNav.classList.remove('active');
                    mobileMenuToggle.innerHTML = '☰';
                }
            });
        });
    }

    // === SCROLL PROGRESS BAR ===
    const progressBar = document.getElementById('scroll-progress');
    if (progressBar) {
        window.addEventListener('scroll', () => {
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            progressBar.style.width = (scrollTop / docHeight * 100) + '%';
        });
    }

    // === PARTICLES CANVAS ===
    const canvas = document.getElementById('particles-canvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');

        // Brave (and some browsers) block canvas via anti-fingerprinting:
        // getContext returns null, or getImageData returns randomised/zeroed pixels.
        // In either case hide the canvas so it doesn't render as an opaque black rect
        // over the page — the body background + CSS orbs remain as fallback.
        const canvasBlocked = (() => {
            if (!ctx) return true;
            try {
                ctx.fillStyle = 'rgba(100, 100, 100, 1)';
                ctx.fillRect(0, 0, 1, 1);
                const d = ctx.getImageData(0, 0, 1, 1).data;
                ctx.clearRect(0, 0, 1, 1);
                // If every channel is 0 the browser silently returned an empty bitmap
                return d[0] === 0 && d[1] === 0 && d[2] === 0 && d[3] === 0;
            } catch (e) {
                return true;
            }
        })();

        if (canvasBlocked) {
            canvas.style.display = 'none';
            document.body.classList.add('no-canvas');
        } else {

        let particles = [];

        const resizeCanvas = () => {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        };
        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        class Particle {
            constructor() { this.reset(); }
            reset() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 2 + 0.5;
                this.speedX = (Math.random() - 0.5) * 0.35;
                this.speedY = (Math.random() - 0.5) * 0.35;
                this.opacity = Math.random() * 0.5 + 0.1;
            }
            update() {
                this.x += this.speedX;
                this.y += this.speedY;
                if (this.x < 0 || this.x > canvas.width || this.y < 0 || this.y > canvas.height) this.reset();
            }
            draw(rgb) {
                ctx.fillStyle = `rgba(${rgb}, ${this.opacity})`;
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        for (let i = 0; i < 150; i++) particles.push(new Particle());

        function drawConnections(rgb) {
            for (let i = 0; i < particles.length; i++) {
                for (let j = i + 1; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < 130) {
                        ctx.strokeStyle = `rgba(${rgb}, ${0.13 * (1 - dist / 130)})`;
                        ctx.lineWidth = 0.6;
                        ctx.beginPath();
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.stroke();
                    }
                }
            }
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const isDark = document.body.classList.contains('dark-theme');
            const style = getComputedStyle(document.body);
            const rgb = isDark
                ? (style.getPropertyValue('--particle-dark').trim() || '34, 211, 238')
                : (style.getPropertyValue('--particle-light').trim() || '79, 70, 229');
            particles.forEach(p => { p.update(); p.draw(rgb); });
            drawConnections(rgb);
            requestAnimationFrame(animate);
        }
        animate();
        } // end else (canvas not blocked)
    }

    // === TYPEWRITER EFFECT ===
    const typewriterEl = document.querySelector('.typewriter-text');
    if (typewriterEl) {
        const text = typewriterEl.dataset.text || typewriterEl.textContent;
        typewriterEl.textContent = '';

        // Insert blinking cursor next to the element
        const cursor = document.createElement('span');
        cursor.classList.add('type-cursor');
        cursor.textContent = '|';
        typewriterEl.parentNode.insertBefore(cursor, typewriterEl.nextSibling);

        let i = 0;
        const type = () => {
            if (i < text.length) {
                typewriterEl.textContent += text[i++];
                setTimeout(type, 80);
            }
        };
        setTimeout(type, 600);
    }

    // === SCROLL REVEAL ===
    const revealEls = document.querySelectorAll('.reveal');
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, idx) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.08 });
    revealEls.forEach(el => revealObserver.observe(el));

    // === ACTIVE NAV ON SCROLL ===
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.main-nav a');
    if (sections.length && navLinks.length) {
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                if (window.scrollY >= section.offsetTop - 160) current = section.id;
            });
            navLinks.forEach(link => {
                link.classList.remove('active-nav');
                if (link.getAttribute('href') && link.getAttribute('href').includes(current) && current) {
                    link.classList.add('active-nav');
                }
            });
        });
    }

    // === SMOOTH SCROLL ===
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            const targetElement = document.querySelector(targetId);
            if (targetElement) targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    // === HIDE MOBILE NAV ON SCROLL ===
    let lastScrollPos = 0;
    window.addEventListener('scroll', function () {
        const current = window.pageYOffset;
        if (window.innerWidth <= 576 && mainNav) {
            if (current > lastScrollPos) {
                mainNav.classList.remove('active');
                if (mobileMenuToggle) mobileMenuToggle.innerHTML = '☰';
            }
        }
        lastScrollPos = current;
    });

    // === CUSTOM CURSOR (desktop only) ===
    if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        document.body.classList.add('custom-cursor');
        const dot = document.createElement('div');
        dot.classList.add('cursor-dot');
        const ring = document.createElement('div');
        ring.classList.add('cursor-ring');
        document.body.appendChild(dot);
        document.body.appendChild(ring);

        let ringX = 0, ringY = 0, mouseX = 0, mouseY = 0;

        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
            dot.style.left = mouseX + 'px';
            dot.style.top = mouseY + 'px';
        });

        (function animateRing() {
            ringX += (mouseX - ringX) * 0.12;
            ringY += (mouseY - ringY) * 0.12;
            ring.style.left = ringX + 'px';
            ring.style.top = ringY + 'px';
            requestAnimationFrame(animateRing);
        })();

        document.querySelectorAll('a, button, .skill-badge, .theme-toggle').forEach(el => {
            el.addEventListener('mouseenter', () => ring.classList.add('hovered'));
            el.addEventListener('mouseleave', () => ring.classList.remove('hovered'));
        });
    }

    // === 3D TILT ON CARDS ===
    document.querySelectorAll('.project-card, .veille-card').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const rotY = ((x / rect.width) - 0.5) * 16;
            const rotX = -((y / rect.height) - 0.5) * 16;
            card.style.transform = `perspective(700px) rotateX(${rotX}deg) rotateY(${rotY}deg) scale(1.04)`;
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
        });
    });

    // === HERO GRADIENT ORBS ===
    // Attached directly to body so they are never clipped by overflow:hidden containers.
    if (document.querySelector('main.project-page') || document.querySelector('.hero-section')) {
        ['hero-orb-1', 'hero-orb-2'].forEach(cls => {
            const orb = document.createElement('div');
            orb.classList.add('hero-orb', cls);
            document.body.appendChild(orb);
        });
    }
});
