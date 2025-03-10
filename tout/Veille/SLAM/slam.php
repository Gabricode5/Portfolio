<?php include '../../lib/common.php';?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300..700&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <title>Veille SLAM</title>
</head>

<body class="light-theme">
    <header>
        <div class="logo"><a href="../../index.php">G</a></div>
        <nav class="main-nav">
            <a href="../../index.php#projets-a">Projets</a>
            <a href="../../index.php#about-a">Compétences</a>
            <a href="../../index.php#Veille-a">Veilles</a>
        </nav>
        <?php include '../../inc/barre.php'; ?>
    </header>

    <main class="container project-page">
        <section class="project-details">
            <h1 class="section-title">Veille Technologique - SLAM</h1>
            <div class="project-meta">
                <div class="project-role">Veille</div>
                <div class="project-date">2023-2025</div>
            </div>

            <div class="project-content">
                <!-- Section Outils -->
                <div class="project-section">
                    <h2>Les outils de veille</h2>
                    <div class="skills-cards">
                        <div class="skill-card">
                            <a class="resultat" href="https://www.pearltrees.com">
                                <strong>Pearltrees</strong>
                                <p>Organisation et partage de contenu</p>
                            </a>
                        </div>
                        <div class="skill-card">
                            <a class="resultat" href="https://www.google.fr/alerts">
                                <strong>Google Alerts</strong>
                                <p>Alertes sur mots-clés</p>
                            </a>
                        </div>
                        <div class="skill-card">
                            <a class="resultat" href="https://feedly.com/">
                                <strong>Feedly</strong>
                                <p>Agrégateur de flux RSS</p>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Section Thème -->
                <div class="project-section">
                    <h2>Mon thème : Les AGI et leurs avancées</h2>
                    <div class="skills-cards">
                        <div class="skill-card">
                            <a class="resultat" href="https://www.pearltrees.com/gabrielguery/artificial-general-inteligence/id87790323">
                                <strong>Accéder à ma veille SLAM</strong>
                                <p>Collection Pearltrees dédiée aux AGI (Intelligence Artificielle Générale)</p>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Section Explications -->
                <div class="project-section">
                    <h2>Qu'est-ce qu'une AGI ?</h2>
                    <p>Une Intelligence Artificielle Générale (AGI) est un type d'intelligence artificielle hypothétique qui aurait la capacité d'apprendre et de comprendre n'importe quelle tâche intellectuelle qu'un être humain peut accomplir. Contrairement aux IA actuelles qui sont spécialisées dans des domaines spécifiques, une AGI pourrait :</p>
                    <ul>
                        <li>Apprendre de manière autonome</li>
                        <li>S'adapter à de nouvelles situations</li>
                        <li>Comprendre des concepts abstraits</li>
                        <li>Résoudre des problèmes complexes</li>
                        <li>Avoir une conscience de soi</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Section Autres Veilles -->
        <section class="related-projects">
            <h2 class="section-title">Autres Veilles</h2>
            <div class="card-container">
                <a class="project-card" href="cyber.php">
                    <div class="card-inner">
                        <h3>Veille Cyber</h3>
                        <div class="card-hover">En savoir plus</div>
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

    <script src="../../main.js"></script>
</body>
</html>