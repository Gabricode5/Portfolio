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
    <title>Stage 1ère année - Gendarmerie</title>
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
            <h1 class="project-hero-title">Gendarmerie Nationale — SOLC</h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Stage</span>
                <span class="project-tag project-tag-date">21 mai – 21 juin 2024 · 1ère année BTS SIO</span>
            </div>
        </div>

        <div class="project-layout">

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">01</span> Présentation</h2>
                <div class="block-content">
                    <p>Stage effectué au sein du <strong>Groupement de la Gendarmerie Départementale de la Sarthe</strong>, dans la Section Opérationnelle de Lutte Contre les Cybermenaces (SOLC).</p>
                    <p>Intégré à l'équipe <strong>SIC</strong> (Systèmes d'Information et de Communication, 8 personnes), chargée de la maintenance des systèmes de communication, réseau, téléphonie, radio et informatique.</p>
                    <div class="doc-grid" style="margin-top: 1.2rem;">
                        <a class="doc-card" href="img/schemasii.png" target="_blank">
                            <span class="doc-icon">🏛️</span>
                            Schéma du SII
                        </a>
                    </div>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">02</span> Mission</h2>
                <div class="block-content">
                    <p>Création d'une <strong>application web</strong> avec base de données pour la gestion des cartes SIM du groupement (plus de 670 cartes), en remplacement d'un fichier Excel.</p>
                    <p>Problématiques à résoudre :</p>
                    <ul>
                        <li>Recherche inefficace (CTRL+F dans Excel)</li>
                        <li>Difficultés de mise à jour des données</li>
                        <li>Absence d'accès concurrent au fichier</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">03</span> Technologies utilisées</h2>
                <div class="skill-badges" style="justify-content: flex-start;">
                    <span class="skill-badge">PHP</span>
                    <span class="skill-badge">HTML</span>
                    <span class="skill-badge">CSS</span>
                    <span class="skill-badge">MySQL</span>
                    <span class="skill-badge">SQL</span>
                    <span class="skill-badge">Figma</span>
                    <span class="skill-badge">Draw.io</span>
                    <span class="skill-badge">Excel</span>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">04</span> Réalisations</h2>
                <div class="doc-grid">
                    <a class="doc-card" href="https://drive.google.com/file/d/1zQu4xGPbSKwSJJgLMYT6faqPpZdiDB49/view" target="_blank">
                        <span class="doc-icon">📋</span>
                        Cahier des charges
                    </a>
                    <a class="doc-card" href="img/schema_bdd.png" target="_blank">
                        <span class="doc-icon">🗄️</span>
                        Schéma base de données
                    </a>
                    <a class="doc-card" href="img/maquette_figma.pdf" target="_blank">
                        <span class="doc-icon">🎨</span>
                        Maquette Figma
                    </a>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">05</span> Ressenti Personnel</h2>
                <div class="block-content">
                    <p>Ce stage m'a permis de découvrir un environnement professionnel structuré et de mieux comprendre les attentes d'une organisation publique.</p>
                    <ul>
                        <li>Meilleure compréhension de la <strong>gestion des données</strong> et des outils répondant aux besoins utilisateurs.</li>
                        <li>Développement des compétences en <strong>création de bases de données</strong>.</li>
                        <li>Expérience concrète de <strong>travail en autonomie</strong>.</li>
                        <li>Prise de conscience de l'importance de la <strong>sécurité des données</strong> dans un contexte sensible.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">06</span> Compétences validées</h2>
                <div class="competences-grid">
                    <a class="competence-card" href="https://docs.google.com/document/d/13ugIv0F8mu3yBNxSSeg6PUOCi1nxMDK5ZvJM_kumiB0/edit" target="_blank">
                        <div class="comp-code">B1.2.3</div>
                        <div class="comp-title">Collecter, suivre et orienter des demandes</div>
                    </a>
                    <a class="competence-card" href="https://docs.google.com/document/d/1QZnf6i0D85NBdS_WcYYjgQ9IUJmnt4_8D3trF5kMj_c/edit" target="_blank">
                        <div class="comp-code">B1.4.1</div>
                        <div class="comp-title">Analyser les objectifs et les modalités d'organisation d'un projet</div>
                    </a>
                </div>
            </section>

        </div>

        <!-- ===== AUTRES PROJETS ===== -->
        <section class="related-projects reveal">
            <h2 class="section-title">Autres Projets</h2>
            <div class="card-container">
                <a class="project-card" href="../portefolio/alternance.php">
                    <div class="card-inner">
                        <h3>PMB Services</h3>
                        <div class="card-hover">Alternance</div>
                    </div>
                </a>
                <a class="project-card" href="../projunerannee/prjun.php">
                    <div class="card-inner">
                        <h3>Toiles Solidaires</h3>
                        <div class="card-hover">Projet BTS</div>
                    </div>
                </a>
                <a class="project-card" href="../image_organisation/image_organisation.php">
                    <div class="card-inner">
                        <h3>Classificateur d'image</h3>
                        <div class="card-hover">Classificateur d'images avec IA</div>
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
