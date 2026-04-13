<?php include '../../../lib/common.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../../style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300..700&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <title>Veille SLAM | Gabriel Guery</title>
</head>

<body class="light-theme veille-quantum">
    <canvas id="particles-canvas"></canvas>
    <div id="scroll-progress"></div>
    <header>
        <div class="logo"><a href="../../../index.php">G</a></div>
        <!--<nav class="main-nav">
            <a href="../../index.php#projets-a">Projets</a>
            <a href="../../index.php#about-a">Compétences</a>
            <a href="../../index.php#Veille-a">Veilles</a>
        </nav>-->
        <?php include '../../../inc/barre.php'; ?>
    </header>

    <main class="container project-page">
        <section class="hero-section">
            <div class="hero-content">
                <h1 class="visually-hidden">Veille Technologique - Informatique Quantique</h1>
                <h2 class="hero-title">Informatique<br>Quantique</h2>
                <div class="social-links">
                    <a href="https://www.pearltrees.com/gabrielguery/developpement-informatique/id89772443" target="_blank">Pearltrees</a>
                    <a href="../Cyber/cyber.php">Cybersécurité banquaire</a>
                    <a href="../../../index.php">Accueil</a>
                </div>
            </div>
            <div class="hero-description">
                <p>Cette veille technologique est consacrée à l'<strong>informatique quantique</strong>, une révolution en devenir dans le domaine des technologies de l'information.</p>
                <p>Elle explore les avancées scientifiques, les applications potentielles et les défis techniques liés à cette technologie émergente.</p>
                <p>Mon objectif est de mieux comprendre les concepts fondamentaux et d'identifier les impacts futurs de l'informatique quantique sur les secteurs clés.</p>
            </div>
        </section>

        <section id="methodo-a" class="skills-section reveal">
            <h2 class="section-title">Ma méthodologie</h2>
            <div class="skills-grid">
                <div class="skills-category">
                    <h3>Outils de veille</h3>
                    <ul>
                        <li>Pearltrees (organisation)</li>
                        <!--<li>Google Alerts (notifications)</li>-->
                        <li>Feedly (agrégateur RSS)</li>
                        <li>Perplexity (recherche approfondie sur le web)</li>
                    </ul>
                </div>
                <div class="skills-category">
                    <h3>Sources d'information</h3>
                    <ul>
                        <li>Pages et forums remontés par Perplexity, notamment des articles scientifiques et des blogs spécialisés dans l'informatique quantique</li>
                    </ul>
                </div>
                <div class="skills-category">
                    <h3>Fréquence d'analyse</h3>
                    <ul>
                        <li>Suivi hebdomadaire (chaque week-end)</li>
                    </ul>
                </div>
            </div>
            <div class="comp-link">
                <a href="https://www.pearltrees.com/gabrielguery/artificial-general-inteligence/id87790323" target="_blank">Accéder à ma collection Pearltrees</a>
            </div>
        </section>

        <!--<section id="articles-a" class="projects-section">
            <h2 class="section-title">Articles clés</h2>
            <div class="card-container">
                <a class="project-card" href="#">
                    <div class="card-inner">
                        <h3>Les défis éthiques des AGI</h3>
                        <div class="card-hover">Lire l'article</div>
                    </div>
                </a>
                <a class="project-card" href="#">
                    <div class="card-inner">
                        <h3>Les avancées technologiques en 2025</h3>
                        <div class="card-hover">Lire l'article</div>
                    </div>
                </a>
                <a class="project-card" href="#">
                    <div class="card-inner">
                        <h3>Impact des AGI sur l'emploi</h3>
                        <div class="card-hover">Lire l'article</div>
                    </div>
                </a>
            </div>
        </section>

        <section id="ressources-a" class="veille-section">
            <h2 class="section-title">Ressources complémentaires</h2>
            <div class="skills-cards">
                <div class="skill-card">
                    <a class="resultat" href="https://www.pearltrees.com" target="_blank">
                        <strong>Pearltrees</strong>
                        <p>Organisation et partage de contenu</p>
                    </a>
                </div>
                <div class="skill-card">
                    <a class="resultat" href="https://feedly.com/" target="_blank">
                        <strong>Feedly</strong>
                        <p>Agrégateur de flux RSS</p>
                    </a>
                </div>
                <div class="skill-card">
                    <a class="resultat" href="https://www.google.fr/alerts" target="_blank">
                        <strong>Google Alerts</strong>
                        <p>Alertes sur mots-clés</p>
                    </a>
                </div>
            </div>
        </section>-->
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

    <script src="../../../main.js"></script>
</body>

</html>