<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300..700&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <title>Gabriel Guery | Développeur</title>
</head>

<body class="light-theme">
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
    
    <main class="container">
        <section class="hero-section">
            <div class="hero-content">
                <h1 class="visually-hidden">Portfolio Gabriel Guery - Développeur Frontend</h1>
                <h2 class="hero-title">Bonjour, je m'appelle<br>Gabriel</h2>
                <div class="social-links">
                    <a href="https://github.com/Gabricode5" target="_blank">GitHub</a>
                    <a href="https://www.linkedin.com/in/gabriel-guery-245717290/" target="_blank">LinkedIn</a>
                    <a href="mailto:gabriel.guery10@gmail.com">Mail</a>
                    <a href="tout\img\CVGABRIEL.pdf">CV</a>
                </div>
            </div>
            <div class="hero-description">
            <p>Actuellement en fin de BTS SIO spécialité SLAM, je me forme aux métiers du développement et de la conception d’applications.</p>
            <p>Passionné par l’intelligence artificielle et la cybersécurité, je poursuis mon parcours en intégrant le Bachelor Développeur en Intelligence Artificielle à l’ECE Rennes (B3) dès la rentrée prochaine.</p>
            <p>Déterminé à évoluer dans des environnements techniques exigeants, je souhaite contribuer à des projets innovants et porteurs de sens en alliant technologie et impact.</p>
            </div>
        </section> 

        <section id="projets-a" class="projects-section">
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
            </div>
        </section>

        <section id="about-a" class="skills-section">
            <h2 class="section-title">Mes compétences</h2>
            <div class="skills-grid">
                <div class="skills-category">
                    <h3>Front-end</h3>
                    <ul>
                        <li>HTML5</li>
                        <li>CSS3</li>
                        <li>Bootstrap</li>
                    </ul>
                </div>
                <div class="skills-category">
                    <h3>Back-end</h3>
                    <ul>
                        <li>PHP</li>
                        <li>Kotlin</li>
                        <li>SQL</li>
                    </ul>
                </div>
                <div class="skills-category">
                    <h3>Outils</h3>
                    <ul>
                        <li>Git</li>
                        <li>PgAdmin / MySql / MongoD</li>
                        <li>Docker</li>
                    </ul>
                </div>
            </div>
            <div class="comp-link">
                <a href="https://docs.google.com/spreadsheets/d/1RHcQo03ZScq_BdqxHdEDjWzQ_a-pShRR/edit#gid=356957135" target="_blank">Feuille de compétences</a>
            </div>
        </section>

        <section id="certifications-a" class="certifications-section">
            <h2 class="section-title">Mes Certifications</h2>
            <div class="certifications-container">
                <!-- Ajoutez d'autres certifications ici -->
                <div class="certification-card">
                    <h3><strong>Comprendre le Web</strong></h3>
                    <p><strong>Organisme émetteur :</strong> openclassrooms</p>
                    <p><strong>Lien :</strong> <a href="https://openclassrooms.com/fr/courses/1946386-comprendre-le-web" target="_blank">Voir le certificat</a></p>
                    <p class="certification-description">Découverte du fonctionnement d’internet, des langages web et des principaux métiers du numérique.</p>
                    <img src="tout\img\Comprendreweb.png"/>                
                </div>

                <!-- Ajoutez d'autres certifications ici -->
                <div class="certification-card">
                    <h3><strong>Créez votre site web avec HTML5 et CSS3</strong></h3>
                    <p><strong>Organisme émetteur :</strong> openclassrooms</p>
                    <p><strong>Lien :</strong> <a href="https://openclassrooms.com/fr/courses/1603881-creez-votre-site-web-avec-html5-et-css3" target="_blank">Voir le certificat</a></p>
                    <p class="certification-description">Formation d’initiation au développement web : création de pages avec HTML5, mise en forme en CSS3, responsive design et mise en ligne d’un site.</p>
                    <img src="tout\img\creesite.png"/>                
                </div>

                <!-- Exemple de certification -->
                <div class="certification-card">
                    <h3><strong>Objectif IA : initiez-vous à l'intelligence artificielle</strong></h3>
                    <p><strong>Organisme émetteur :</strong> openclassrooms</p>
                    <p><strong>Lien :</strong> <a href="https://openclassrooms.com/fr/courses/6417031-objectif-ia-initiez-vous-a-lintelligence-artificielle" target="_blank">Voir le certificat</a></p>
                    <p class="certification-description">Introduction à l’intelligence artificielle, ses applications, ses enjeux et les bases du machine learning.</p>
                    <img src="tout\img\OjectifIA.png"/>                   
                </div>
            </div>
        </section>

        <section id="Veille-a" class="veille-section">
            <h2 class="section-title">Mes veilles</h2>
            <div class="card-container">
                <a class="veille-card" href="tout\Veille\Cyber\cyber.php">
                    <div class="card-inner">
                        <h3>Cybersécurité dans le domaine banquaire</h3>
                        <div class="card-hover">Découvrir</div>
                    </div>
                </a>
                <a class="veille-card" href="tout\Veille\SLAM\slam.php">
                    <div class="card-inner">
                        <h3>AGI</h3>
                        <div class="card-hover">Découvrir</div>
                    </div>
                </a>
                <a class="veille-card" href="tout\Veille\veille3\info_quantique.php">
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