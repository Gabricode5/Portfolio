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
    <title>Classification d'images IA | Gabriel Guery</title>
</head>

<body class="light-theme">
    <canvas id="particles-canvas"></canvas>
    <div id="scroll-progress"></div>
    <button type="button" class="theme-toggle-corner" data-theme-toggle aria-label="Changer de thème">
        <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"></path></svg>
        <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path></svg>
    </button>

    <main class="project-page">

        <div class="project-hero reveal">
            <a class="project-breadcrumb" href="../../../index.php#projets-a">← Projets</a>
            <h1 class="project-hero-title">Classification d'images par IA</h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Projet personnel</span>
                <span class="project-tag project-tag-date">2025</span>
            </div>
        </div>

        <div class="project-layout">

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">01</span> Contexte & Objectifs</h2>
                <div class="block-content">
                    <p>Application Python de classification d'images par intelligence artificielle, conçue pour démontrer des compétences en IA, développement Python et création d'interfaces utilisateur via <strong>Gradio</strong>.</p>
                    <p>Le projet exploite un modèle de vision par ordinateur préentraîné (<strong>ResNet50</strong>) via TensorFlow, accessible depuis une interface web intuitive.</p>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">02</span> Fonctionnalités</h2>
                <div class="block-content">
                    <ul>
                        <li>Chargement d'images locales ou en ligne par l'utilisateur.</li>
                        <li>Affichage de la classe prédite avec le <strong>score de confiance</strong>.</li>
                        <li>Affichage des <strong>5 classes les plus probables</strong> avec leur pourcentage.</li>
                        <li>Interface web avec glisser-déposer ou bouton d'upload.</li>
                        <li>Sauvegarde des prédictions dans un fichier <code>.csv</code>.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">03</span> Technologies utilisées</h2>
                <div class="skill-badges" style="justify-content: flex-start;">
                    <span class="skill-badge">Python 3.10+</span>
                    <span class="skill-badge">TensorFlow</span>
                    <span class="skill-badge">ResNet50</span>
                    <span class="skill-badge">Gradio</span>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">04</span> Interface & Démonstration</h2>
                <img src="img/Image_organisation.png" alt="Aperçu interface Gradio" class="project-image">
                <div class="doc-grid" style="margin-top: 1.2rem;">
                    <a class="doc-card" href="https://gabricode-image-organisation.hf.space/" target="_blank">
                        <span class="doc-icon">🚀</span>
                        Démo Hugging Face
                    </a>
                    <a class="doc-card" href="https://github.com/Gabricode5/IMAGE_ORGANISATION" target="_blank">
                        <span class="doc-icon">💻</span>
                        Code source GitHub
                    </a>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">05</span> Ressenti Personnel</h2>
                <div class="block-content">
                    <p>Ce projet m'a permis de renforcer mes compétences pratiques en IA, notamment dans l'exploitation de modèles de <strong>vision par ordinateur</strong> et la construction d'une interface utilisateur complète avec Gradio.</p>
                    <p>Il m'a également sensibilisé aux problématiques de <strong>déploiement d'applications IA</strong> sur le web.</p>
                </div>
            </section>

        </div>

        <!-- ===== AUTRES PROJETS ===== -->
        <section class="related-projects reveal">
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
        <div class="footer-content">© 2025 Gabriel Guery</div>
    </footer>

    <script src="../../../main.js"></script>
</body>
</html>
