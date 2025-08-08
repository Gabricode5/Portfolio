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
    <title>Classification d\'images IA</title>
</head>

<body class="light-theme">
    <header>
        <div class="logo"><a href="../../../index.php">G</a></div>
        <nav class="main-nav">
            <a href="../../../index.php#projets-a">Projets</a>
            <a href="../../../index.php#about-a">Compétences</a>
            <a href="../../../index.php#Veille-a">Veilles</a>
        </nav>
        <?php include '../../../inc/barre.php'; ?>
    </header>

    <main class="container project-page">
        <section class="project-details">
            <h1 class="section-title">Classification d’images par Intelligence Artificielle</h1>
            <div class="project-meta">
                <div class="project-role">Projet personnel</div>
                <div class="project-date">2025</div>
            </div>
            <div class="project-content">
                <div class="project-section">
                    <h2>Contexte & Objectifs</h2>
                    <p>Ce projet Python vise à créer une application de classification d’images à l’aide de l’intelligence artificielle, afin de démontrer mes compétences en IA, en développement Python et en création d’interfaces utilisateur via <strong>Gradio</strong></p>
                </div><br>

                <div class="project-section">
                    <h2>Fonctionnalités principales</h2>
                    <ul>
                        <li>Utilisation d’un modèle préentraîné de vision par ordinateur (<strong>ResNet50</strong>) via TensorFlow.</li>
                        <li>Chargement d’images locales ou en ligne par l’utilisateur.</li>
                        <li>Affichage de la classe prédite (ex : “golden retriever”, “sports car”, etc.) avec le score de confiance.</li>
                        <li>Interface web simple et intuitive réalisée avec <strong>Gradio</strong> (glisser-déposer ou bouton d’upload).</li>
                        <li>Affichage de l’image et du texte prédictif.</li>
                    </ul>
                </div><br>

                <div class="project-section">
                    <h2>Fonctionnalités bonus</h2>
                    <ul>
                        <li>Affichage des 5 classes les plus probables avec leur pourcentage.</li>
                        <li>Sauvegarde des prédictions dans un fichier <code>.csv</code> (image, prédiction, probabilité).</li>
                    </ul>
                </div><br>

                <div class="project-section">
                    <h2>Interface utilisateur</h2>
                    <img src="img/Image_organisation.png" alt="Aperçu interface Gradio" class="project-image">
                </div>

                <div class="project-section">
                    <h2>Technologies utilisées</h2>
                    <ul>
                        <li>Python 3.10+</li>
                        <li>TensorFlow</li>
                        <li>ResNet50</li>
                        <li>Gradio</li>
                    </ul>
                </div><br>

                <div class="subsection">
                        <h3>Réalisations :</h3>
                        <div class="skills-cards">
                            <div class="skill-card">
                                <a class="resultat" href="https://gabricode-image-organisation.hf.space/">
                                    <strong>🔗 Démo en ligne sur Hugging Face</strong>
                                </a>
                            </div>
                            <div class="skill-card">
                                <a class="resultat" href="https://github.com/Gabricode5/IMAGE_ORGANISATION">
                                    <strong>📁 Code source sur GitHub</strong>
                                </a> 
                            </div>
                        </div>
                    </div><br>


                <div class="project-section">
                    <h2>Ressenti personnel</h2>
                    <p>Ce projet m’a permis de renforcer mes compétences pratiques en IA, notamment dans l’exploitation de modèles de vision par ordinateur et dans la construction d’une interface utilisateur complète avec Gradio. Il m’a également sensibilisé aux problématiques de déploiement d’applications IA sur le web.</p>
                </div>
            </div>
        </section>

        <section class="related-projects">
            <h2 class="section-title">Autres Projets</h2>
            <div class="card-container">
                <a class="project-card" href="../projunerannee/prjun.php">
                    <div class="card-inner">
                        <h3>Toiles Solidaires</h3>
                        <div class="card-hover">Projet BTS</div>
                    </div>
                </a>
                <a class="project-card" href="../stage1erann/stagun.php">
                    <div class="card-inner">
                        <h3>Gendarmerie Départementale de la Sarthe</h3>
                        <div class="card-hover">Stage 1ère année BTS</div>
                    </div>
                </a>
                <a class="project-card" href="../portefolio/alternance.php">
                    <div class="card-inner">
                        <h3>PMB Services</h3>
                        <div class="card-hover">Alternance</div>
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

    <script src="../../../main.js"></script>
</body>
</html>