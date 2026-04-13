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
    <title>Alternance - PMB Services</title>
</head>

<body class="light-theme">
    <canvas id="particles-canvas"></canvas>
    <div id="scroll-progress"></div>
    <header>
        <div class="logo"><a href="../../../index.php">G</a></div>
        <nav class="main-nav">
            <a href="../../../index.php#projets-a">Projets</a>
            <a href="../../../index.php#about-a">Compétences</a>
            <a href="../../../index.php#Veille-a">Veilles</a>
        </nav>
        <?php include '../../../inc/barre.php'; ?>
    </header>

    <main class="project-page">

        <!-- ===== PROJET 1 : PMB SAV ===== -->
        <div class="project-hero reveal">
            <a class="project-breadcrumb" href="../../../index.php#projets-a">← Projets</a>
            <h1 class="project-hero-title">PMB Services — SAV</h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Alternance</span>
                <span class="project-tag project-tag-date">2ème année BTS SIO · 15 juillet – janvier</span>
            </div>
        </div>

        <div class="project-layout">

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">01</span> Contexte & Objectifs</h2>
                <div class="block-content">
                    <p>J'effectue mon alternance au sein de l'entreprise <strong>PMB Services</strong>, qui édite et développe PMB, un outil de référence de gestion documentaire 100 % libre.</p>
                    <p>En tant que membre du <strong>Pôle SAV</strong>, je suis chargé de répondre aux demandes des clients concernant les services qu'ils ont acquis — gestion des tickets, questions techniques et besoins d'assistance.</p>
                    <div class="doc-grid" style="margin-top: 1.2rem;">
                        <a class="doc-card" href="http://etu.bts-malraux72.net/~g.guery/Portfolio/tout/projet/portefolio/img/internPmbService.png" target="_blank">
                            <span class="doc-icon">🏢</span>
                            Schéma structure interne
                        </a>
                        <a class="doc-card" href="http://etu.bts-malraux72.net/~g.guery/Portfolio/tout/projet/portefolio/img/bddpmb.png" target="_blank">
                            <span class="doc-icon">🗄️</span>
                            Schéma BDD PMB
                        </a>
                    </div>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">02</span> Outils utilisés</h2>
                <div class="skill-badges" style="justify-content: flex-start;">
                    <span class="skill-badge">MyPMB</span>
                    <span class="skill-badge">PMBpro</span>
                    <span class="skill-badge">PhpMyAdmin</span>
                    <span class="skill-badge">SQL</span>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">03</span> Ressenti Personnel</h2>
                <div class="block-content">
                    <p>Travailler au Pôle SAV a été une expérience très enrichissante. J'ai découvert les enjeux liés à la gestion des demandes clients et l'importance d'un service d'assistance technique efficace.</p>
                    <ul>
                        <li>Développement de mes compétences en <strong>communication</strong> lors des échanges clients.</li>
                        <li>Expérience concrète dans la gestion des <strong>priorités et des urgences</strong>.</li>
                        <li>Prise de conscience de l'importance de la <strong>collaboration inter-pôles</strong>.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">04</span> Compétences validées</h2>
                <div class="competences-grid">
                    <a class="competence-card" href="https://docs.google.com/spreadsheets/d/1RHcQo03ZScq_BdqxHdEDjWzQ_a-pShRR/edit?gid=356957135#gid=356957135" target="_blank">
                        <div class="comp-code">B1.2</div>
                        <div class="comp-title">Réponse aux incidents et aux demandes d'assistance et d'évolution</div>
                        <ul>
                            <li>Traiter les demandes concernant les applications</li>
                            <li>Collecter, suivre et orienter des demandes</li>
                        </ul>
                    </a>
                </div>
            </section>

        </div>

        <hr class="project-divider">

        <!-- ===== PROJET 2 : PMB DEV ===== -->
        <div class="project-hero reveal">
            <h1 class="project-hero-title">PMB Services — DEV</h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Alternance</span>
                <span class="project-tag project-tag-date">2ème année BTS SIO</span>
            </div>
        </div>

        <div class="project-layout">

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">01</span> Contexte & Objectifs</h2>
                <div class="block-content">
                    <p class="block-heading">Application Web IA pour l'Exploitation des Bases de Connaissances Internes</p>
                    <p>L'objectif est de créer un outil d'aide au diagnostic et de recherche d'information, destiné à soutenir l'assistance technique et à faciliter l'accès aux connaissances pour les collaborateurs.</p>
                    <p>Actuellement, les informations sont stockées de façon désorganisée dans <strong>MyPMB</strong>, ce qui entraîne des recherches lentes et peu fluides.</p>
                    <p><strong>Fonctionnalités clés :</strong></p>
                    <ul>
                        <li><strong>Aide au diagnostic :</strong> analyse des symptômes et proposition de diagnostics.</li>
                        <li><strong>Recherche rapide</strong> dans les bases de connaissances internes.</li>
                        <li><strong>Aide à la rédaction :</strong> génération et correction de réponses clients.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">02</span> Technologies utilisées</h2>
                <div class="skill-badges" style="justify-content: flex-start;">
                    <span class="skill-badge">PHP</span>
                    <span class="skill-badge">Vue.js</span>
                    <span class="skill-badge">Fat-Free</span>
                    <span class="skill-badge">JSON</span>
                    <span class="skill-badge">MySQL</span>
                    <span class="skill-badge">MariaDB</span>
                    <span class="skill-badge">Mistral AI</span>
                    <span class="skill-badge">Figma</span>
                    <span class="skill-badge">Beesbusy</span>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">03</span> Réalisations</h2>
                <div class="doc-grid">
                    <a class="doc-card" href="http://etu.bts-malraux72.net/~g.guery/Portfolio/tout/projet/portefolio/img/cahier%20des%20charges%20fonctionnel.pdf" target="_blank">
                        <span class="doc-icon">📋</span>
                        Cahier des charges
                    </a>
                    <a class="doc-card" href="http://etu.bts-malraux72.net/~g.guery/Portfolio/tout/projet/portefolio/img/Appli_Web.png" target="_blank">
                        <span class="doc-icon">🗺️</span>
                        Schéma architecture
                    </a>
                    <a class="doc-card" href="http://etu.bts-malraux72.net/~g.guery/Portfolio/tout/projet/portefolio/img/diagramclass.png" target="_blank">
                        <span class="doc-icon">📐</span>
                        Diagramme de classe
                    </a>
                    <a class="doc-card" href="http://etu.bts-malraux72.net/~g.guery/Portfolio/tout/projet/portefolio/img/maquette_intelligator.pdf" target="_blank">
                        <span class="doc-icon">🎨</span>
                        Maquette Intelligator
                    </a>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">04</span> Ressenti Personnel</h2>
                <div class="block-content">
                    <p>Participer au développement d'une application web intégrant l'IA a été une opportunité unique pour approfondir mes compétences techniques et découvrir de nouvelles approches.</p>
                    <ul>
                        <li>Meilleure compréhension de l'<strong>intégration de l'IA</strong> dans une app web.</li>
                        <li>Perfectionnement en <strong>PHP, Vue.js</strong> et le framework Fat-Free.</li>
                        <li>Expérience concrète en <strong>conception de BDD relationnelles</strong> avec MariaDB.</li>
                        <li>Maîtrise de <strong>Figma</strong> pour créer des interfaces utilisateur intuitives.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">05</span> Compétences validées</h2>
                <div class="competences-grid">
                    <a class="competence-card" href="https://docs.google.com/spreadsheets/d/1RHcQo03ZScq_BdqxHdEDjWzQ_a-pShRR/edit?gid=356957135#gid=356957135" target="_blank">
                        <div class="comp-code">B1.3.3</div>
                        <div class="comp-title">Participer à l'évolution d'un site Web exploitant les données de l'organisation</div>
                    </a>
                    <a class="competence-card" href="https://docs.google.com/spreadsheets/d/1RHcQo03ZScq_BdqxHdEDjWzQ_a-pShRR/edit?gid=356957135#gid=356957135" target="_blank">
                        <div class="comp-code">B1.4</div>
                        <div class="comp-title">Travail en mode projet</div>
                        <ul>
                            <li>Analyser les objectifs et les modalités d'organisation d'un projet</li>
                            <li>Planifier les activités</li>
                        </ul>
                    </a>
                    <a class="competence-card" href="https://docs.google.com/spreadsheets/d/1RHcQo03ZScq_BdqxHdEDjWzQ_a-pShRR/edit?gid=356957135#gid=356957135" target="_blank">
                        <div class="comp-code">B1.5</div>
                        <div class="comp-title">Mettre à disposition des utilisateurs un service informatique</div>
                        <ul>
                            <li>Déployer un service</li>
                            <li>Réaliser les tests d'intégration et d'acceptation</li>
                            <li>Accompagner les utilisateurs dans la mise en place</li>
                        </ul>
                    </a>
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
