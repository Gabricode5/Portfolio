<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300..700&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <title>Gabriel Guery | Développeur</title>
</head>

<body class="light-theme">
    <canvas id="particles-canvas"></canvas>
    <div id="scroll-progress"></div>
    <button type="button" class="theme-toggle-corner" data-theme-toggle aria-label="Changer de thème">
        <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"></path></svg>
        <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path></svg>
    </button>

    <main>
        <section class="hero-section home-hero">
            <div class="hero-content">
                <h1 class="visually-hidden">Portfolio Gabriel Guery - Développeur Frontend</h1>
                <h2 class="hero-title">Bonjour, je m'appelle<br><span class="typewriter-text hero-name-gradient" data-text="Gabriel">Gabriel</span></h2>
                <p class="hero-subtitle"><span class="hero-tag">// </span>Développeur IA &amp; Web</p>
                <div class="social-links">
                    <a href="https://github.com/Gabricode5" target="_blank">GitHub</a>
                    <a href="https://www.linkedin.com/in/gabriel-guery-245717290/" target="_blank">LinkedIn</a>
                    <a href="mailto:gabriel.guery10@gmail.com">Mail</a>
                    <a href="tout/img/CVGABRIEL.pdf">CV</a>
                </div>
            </div>
            <div class="hero-network" aria-label="Navigation rapide vers les sections du site">
                <div class="network-globe">
                    <div class="network-ring ring-outer"></div>
                    <div class="network-ring ring-inner"></div>
                    <svg class="network-lines" viewBox="0 0 300 300" aria-hidden="true">
                        <defs>
                            <linearGradient id="branchGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="var(--branch-start)" />
                                <stop offset="100%" stop-color="var(--branch-end)" />
                            </linearGradient>
                        </defs>
                        <path class="network-branch" d="M150,150 Q168,87 150,24"></path>
                        <path class="network-branch" d="M150,150 Q204.27,113.4 269.7,111"></path>
                        <path class="network-branch" d="M150,150 Q172.49,211.58 224.1,252"></path>
                        <path class="network-branch" d="M150,150 Q127.51,211.58 75.9,252"></path>
                        <path class="network-branch" d="M150,150 Q100,110 30.3,111"></path>
                    </svg>
                    <div class="network-core">
                        <span class="core-mark">G</span>
                    </div>
                    <a href="#projets-a" class="network-node" style="--nx:50%; --ny:8%;">
                        <span class="node-badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"/></svg>
                        </span>
                        <span class="node-text"><span class="node-title">Projets</span><span class="node-subtitle">Mes réalisations</span></span>
                    </a>
                    <a href="#apropos-a" class="network-node" style="--nx:89.9%; --ny:37%;">
                        <span class="node-badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>
                        </span>
                        <span class="node-text"><span class="node-title">À propos</span><span class="node-subtitle">Mon parcours</span></span>
                    </a>
                    <a href="#certifications-a" class="network-node" style="--nx:74.7%; --ny:84%;">
                        <span class="node-badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"/><path d="M8.5 13L7 22l5-3 5 3-1.5-9"/></svg>
                        </span>
                        <span class="node-text"><span class="node-title">Certifications</span><span class="node-subtitle">Mes diplômes</span></span>
                    </a>
                    <a href="#Veille-a" class="network-node" style="--nx:25.3%; --ny:84%;">
                        <span class="node-badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg>
                        </span>
                        <span class="node-text"><span class="node-title">Veilles</span><span class="node-subtitle">Mes recherches</span></span>
                    </a>
                    <a href="#about-a" class="network-node" style="--nx:10.1%; --ny:37%;">
                        <span class="node-badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6L2 12l6 6M16 6l6 6-6 6"/></svg>
                        </span>
                        <span class="node-text"><span class="node-title">Compétences</span><span class="node-subtitle">Mes expertises</span></span>
                    </a>
                </div>
                <p class="network-caption"><span class="hero-tag">// </span>Naviguer dans mon univers</p>
            </div>
        </section>

        <section id="apropos-a" class="apropos-section reveal">
            <h2 class="section-title">À propos de moi</h2>
            <div class="hero-description">
            <p>Actuellement en alternance chez Martin Technologies, je travaille sur l’intégration de solutions d’intelligence artificielle au sein de l’entreprise, spécialisée dans le secteur secondaire.</p>
            <p>Étudiant à l’ECE Rennes, je poursuis un Bachelor «Développeur en Intelligence Artificielle», où je perfectionne mes compétences en développement, machine learning et innovation technologique.</p>
            <p>Enthousiasmé par la technologie, je souhaite contribuer à des projets ambitieux  à fort impact social/technologique, combinant performance et innovation.</p>
            </div>
        </section>

        <section id="projets-a" class="projects-section reveal">
            <h2 class="section-title">Mes projets</h2>
            <div class="card-container">
                <a class="project-card" href="tout/projet/portefolio/alternance.php">
                    <div class="card-inner">
                        <h3>PMB Services</h3>
                        <div class="card-hover">Alternance</div>
                    </div>
                </a>
                <a class="project-card" href="tout/projet/projunerannee/prjun.php">
                    <div class="card-inner">
                        <h3>Toiles Solidaires</h3>
                        <div class="card-hover">Projet BTS</div>
                    </div>
                </a>
                <a class="project-card" href="tout/projet/stage1erann/stagun.php">
                    <div class="card-inner">
                        <h3>Gendarmerie Départementale de la Sarthe</h3>
                        <div class="card-hover">Stage 1ère année BTS</div>
                    </div>
                </a>
                <a class="project-card" href="tout/projet/image_organisation/image_organisation.php">
                    <div class="card-inner">
                        <h3>Classificateur d'image</h3>
                        <div class="card-hover">Classificateur d’images avec IA</div>
                    </div>
                </a>
            </div>
        </section>

        <section id="about-a" class="skills-section reveal">
            <h2 class="section-title">Mes compétences</h2>
            <div class="skills-grid">
                <div class="skills-category">
                    <span class="skill-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6L2 12l6 6M16 6l6 6-6 6"/></svg></span>
                    <h3>Front-end</h3>
                    <div class="skill-badges">
                        <span class="skill-badge">HTML5</span>
                        <span class="skill-badge">CSS3</span>
                        <span class="skill-badge">Bootstrap</span>
                        <span class="skill-badge">Vue.js</span>
                        <span class="skill-badge">JavaScript</span>
                    </div>
                </div>
                <div class="skills-category">
                    <span class="skill-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="7" rx="1.5"></rect><rect x="2" y="14" width="20" height="7" rx="1.5"></rect><line x1="6" y1="6.5" x2="6.01" y2="6.5"></line><line x1="6" y1="17.5" x2="6.01" y2="17.5"></line></svg></span>
                    <h3>Back-end</h3>
                    <div class="skill-badges">
                        <span class="skill-badge">PHP</span>
                        <span class="skill-badge">Python</span>
                        <span class="skill-badge">Kotlin</span>
                        <span class="skill-badge">SQL</span>
                        <span class="skill-badge">REST API</span>
                    </div>
                </div>
                <div class="skills-category">
                    <span class="skill-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="6" width="12" height="12" rx="1.5"></rect><rect x="10" y="10" width="4" height="4"></rect><path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"></path></svg></span>
                    <h3>IA & Outils</h3>
                    <div class="skill-badges">
                        <span class="skill-badge">Mistral AI</span>
                        <span class="skill-badge">Git</span>
                        <span class="skill-badge">Docker</span>
                        <span class="skill-badge">MySQL</span>
                        <span class="skill-badge">PostgreSQL</span>
                        <span class="skill-badge">Figma</span>
                    </div>
                </div>
            </div>
            <div class="comp-link">
                <a href="https://docs.google.com/spreadsheets/d/1RHcQo03ZScq_BdqxHdEDjWzQ_a-pShRR/edit#gid=356957135" target="_blank">Feuille de compétences</a>
            </div>
        </section>

        <section id="certifications-a" class="certifications-section reveal">
            <h2 class="section-title">Mes Certifications</h2>
            <div class="certifications-container">
                <!-- Ajoutez d'autres certifications ici -->
                <div class="certification-card">
                    <span class="cert-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"></circle><path d="M8.5 13L7 22l5-3 5 3-1.5-9"></path></svg></span>
                    <h3><strong>Comprendre le Web</strong></h3>
                    <p><strong>Organisme émetteur :</strong> openclassrooms</p>
                    <p class="certification-description">Découverte du fonctionnement d’internet, des langages web et des principaux métiers du numérique.</p>
                    <a class="cert-link" href="tout/img/Comprendreweb.png" target="_blank">Voir le certificat</a>
                </div>

                <!-- Ajoutez d'autres certifications ici -->
                <div class="certification-card">
                    <span class="cert-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"></circle><path d="M8.5 13L7 22l5-3 5 3-1.5-9"></path></svg></span>
                    <h3><strong>Créez votre site web avec HTML5 et CSS3</strong></h3>
                    <p><strong>Organisme émetteur :</strong> openclassrooms</p>
                    <p class="certification-description">Formation d’initiation au développement web : création de pages avec HTML5, mise en forme en CSS3, responsive design et mise en ligne d’un site.</p>
                    <a class="cert-link" href="tout/img/creesite.png" target="_blank">Voir le certificat</a>
                </div>

                <!-- Exemple de certification -->
                <div class="certification-card">
                    <span class="cert-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"></circle><path d="M8.5 13L7 22l5-3 5 3-1.5-9"></path></svg></span>
                    <h3><strong>Objectif IA : initiez-vous à l'intelligence artificielle</strong></h3>
                    <p><strong>Organisme émetteur :</strong> openclassrooms</p>
                    <p class="certification-description">Introduction à l’intelligence artificielle, ses applications, ses enjeux et les bases du machine learning.</p>
                    <a class="cert-link" href="tout/img/OjectifIA.png" target="_blank">Voir le certificat</a>
                </div>
            </div>
        </section>

        <section id="Veille-a" class="veille-section reveal">
            <h2 class="section-title">Mes veilles</h2>
            <div class="card-container">
                <a class="veille-card" href="tout/Veille/Cyber/cyber.php">
                    <div class="card-inner">
                        <h3>Cybersécurité dans le domaine banquaire</h3>
                        <div class="card-hover">Découvrir</div>
                    </div>
                </a>
                <a class="veille-card" href="tout/Veille/SLAM/slam.php">
                    <div class="card-inner">
                        <h3>AGI</h3>
                        <div class="card-hover">Découvrir</div>
                    </div>
                </a>
                <a class="veille-card" href="tout/Veille/veille3/info_quantique.php">
                    <div class="card-inner">
                        <h3>Informatique Quantique</h3>
                        <div class="card-hover">Découvrir</div>
                    </div>
                </a>
            </div>
        </section>
    </main>
    
    <footer>
        <div class="footer-wave">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="footerWaveGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="var(--wave-start)" />
                        <stop offset="100%" stop-color="var(--wave-end)" />
                    </linearGradient>
                </defs>
                <path d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z" class="shape-fill"></path>
            </svg>
        </div>
        <div class="footer-content">
            © 2026 Gabriel Guery
        </div>
    </footer>

    <div class="cert-lightbox" id="certLightbox" aria-hidden="true">
        <button type="button" class="cert-lightbox-close" aria-label="Fermer">&times;</button>
        <div class="cert-lightbox-frame">
            <img class="cert-lightbox-img" id="certLightboxImg" src="" alt="">
        </div>
    </div>

    <script src="main.js"></script>
</body>
</html>