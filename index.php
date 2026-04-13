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
    <header>
        <div class="logo"><a href="index.php">G</a></div>
        <nav class="main-nav">
            <a href="#projets-a">Projets</a>
            <a href="#about-a">Compétences</a>
            <a href="#certifications-a">Certifications</a>
            <a href="#Veille-a">Veilles</a>
        </nav>
        <?php include 'inc/barre.php'; ?>
    </header>
    
    <main>
        <section class="hero-section">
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
                    <h3><strong>Comprendre le Web</strong></h3>
                    <p><strong>Organisme émetteur :</strong> openclassrooms</p>
                    <p><strong>Lien :</strong> <a href="tout/img/Comprendreweb.png" target="_blank">Voir le certificat</a></p>
                    <p class="certification-description">Découverte du fonctionnement d’internet, des langages web et des principaux métiers du numérique.</p>
                </div>

                <!-- Ajoutez d'autres certifications ici -->
                <div class="certification-card">
                    <h3><strong>Créez votre site web avec HTML5 et CSS3</strong></h3>
                    <p><strong>Organisme émetteur :</strong> openclassrooms</p>
                    <p><strong>Lien :</strong> <a href="tout/img/creesite.png" target="_blank">Voir le certificat</a></p>
                    <p class="certification-description">Formation d’initiation au développement web : création de pages avec HTML5, mise en forme en CSS3, responsive design et mise en ligne d’un site.</p>
                </div>

                <!-- Exemple de certification -->
                <div class="certification-card">
                    <h3><strong>Objectif IA : initiez-vous à l'intelligence artificielle</strong></h3>
                    <p><strong>Organisme émetteur :</strong> openclassrooms</p>
                    <p><strong>Lien :</strong> <a href="tout/img/OjectifIA.png" target="_blank">Voir le certificat</a></p>
                    <p class="certification-description">Introduction à l’intelligence artificielle, ses applications, ses enjeux et les bases du machine learning.</p>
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
                <path d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z" class="shape-fill"></path>
            </svg>
        </div>
        <div class="footer-content">
            © 2025 Gabriel Guery
        </div>
    </footer>
    
    <script src="main.js"></script>
</body>
</html>