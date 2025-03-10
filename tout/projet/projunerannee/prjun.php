<?php 
include '../../../lib/common.php';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../../style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300..700&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300..700&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <title>Projets 1ère année | Gabriel Guery</title>
    <style>
        .projet-section {
            padding: 3rem 0;
        }
        
        .projet-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            border-radius: var(--border-radius);
        }
        
        .light-theme .projet-container {
            background-color: var(--light-card);
            box-shadow: var(--shadow);
        }
        
        .dark-theme .projet-container {
            background-color: var(--dark-card);
            box-shadow: var(--shadow);
        }
        
        .projet-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .projet-title {
            font-family: "Comfortaa", sans-serif;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .projet-subtitle {
            font-family: "Comfortaa", sans-serif;
            font-size: 1.8rem;
            margin: 2.5rem 0 1.5rem;
            position: relative;
            padding-left: 1rem;
        }
        
        .projet-subtitle::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            transition: var(--transition);
        }
        
        .light-theme .projet-subtitle::before {
            background-color: var(--light-accent);
        }
        
        .dark-theme .projet-subtitle::before {
            background-color: var(--dark-accent);
        }
        
        .projet-section-title {
            font-family: "Comfortaa", sans-serif;
            font-size: 1.5rem;
            margin: 1.5rem 0 1rem;
        }
        
        .projet-content {
            line-height: 1.8;
            margin-bottom: 1.5rem;
        }
        
        .projet-link-list {
            margin: 1rem 0;
        }
        
        .projet-link {
            display: block;
            margin: 0.5rem 0;
            text-decoration: none;
            transition: var(--transition);
        }
        
        .light-theme .projet-link {
            color: var(--light-accent);
        }
        
        .dark-theme .projet-link {
            color: var(--dark-accent);
        }
        
        .projet-link:hover {
            text-decoration: underline;
        }
        
        .competences-box {
            margin: 1.5rem 0;
            padding: 1.5rem;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }
        
        .light-theme .competences-box {
            background-color: rgba(59, 130, 246, 0.1);
            border-left: 4px solid var(--light-accent);
        }
        
        .dark-theme .competences-box {
            background-color: rgba(96, 165, 250, 0.1);
            border-left: 4px solid var(--dark-accent);
        }
        
        .stack-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        
        .stack-item {
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius);
            font-size: 0.9rem;
            transition: var(--transition);
        }
        
        .light-theme .stack-item {
            background-color: var(--light-accent);
            color: white;
        }
        
        .dark-theme .stack-item {
            background-color: var(--dark-accent);
            color: var(--dark-bg);
        }
        
        .other-projects {
            margin-top: 3rem;
            text-align: center;
        }
        
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        
        .project-card {
            text-decoration: none;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            transition: var(--transition);
            text-align: center;
        }
        
        .light-theme .project-card {
            background-color: var(--light-card);
            box-shadow: var(--shadow);
        }
        
        .dark-theme .project-card {
            background-color: var(--dark-card);
            box-shadow: var(--shadow);
        }
        
        .project-card:hover {
            transform: translateY(-5px);
        }
        
        .project-card h3 {
            font-family: "Comfortaa", sans-serif;
            margin-bottom: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .projet-title {
                font-size: 2rem;
            }
            
            .projet-subtitle {
                font-size: 1.5rem;
            }
            
            .projet-section-title {
                font-size: 1.3rem;
            }
        }
    </style>
</head>

<body class="light-theme">
    <header>
        <div class="gg"><a class="gg" href="../../../index.php">G</a></div>
        <div class="Groupe-titre">
            <div class="NOM-projet">Projets 1ère année</div>
            <div class="droit">
                <div class="Raison">Cours</div>
                <div class="Date">année BTS SIO</div>
            </div>
        </div>
        <?php include '../../../inc/barre.php'; ?>
    </header>
    
    <div class="mainfoot" style="margin-top: 100px;">
        <main>
            <div class="projet-container">
                <div class="projet-header">
                    <h1 class="projet-title">Projets de première année BTS SIO</h1>
                </div>
                
                <!-- Projet 1 -->
                <section id="sem1" class="projet-section">
                    <h2 class="projet-subtitle">Informatisation Maison des ligues de Lorraine (semestre 1)</h2>
                    
                    <h3 class="projet-section-title">Contexte & Objectifs</h3>
                    <div class="projet-content">
                        <p>La Maison des Ligues de Lorraine (M2L) a pour mission de fournir des espaces et des services aux différentes
                        ligues sportives régionales et à d'autres structures hébergées. La M2L est une structure financée par le Conseil
                        Régional de Lorraine dont l'administration est déléguée au Comité Régional Olympique et Sportif de Lorraine (CROSL).</p>
                        
                        <p>Nous étions trois à réaliser ce projet :</p>
                        <ul>
                            <li>Thaisa Rousseau</li>
                            <li>Nicolas Vilain-Van Compernolle</li>
                            <li>Gabriel Guery</li>
                        </ul>
                    </div>
                    
                    <h3 class="projet-section-title">Les étapes de réalisation</h3>
                    <div class="projet-content">
                        <ul>
                            <li>Mission 1 - Développement de l'équipe en place</li>
                            <li>Mission 2 - Partage de document</li>
                            <li>Mission 3 - GLPI</li>
                            <li>Mission 4 - Mise en place d'un ERP</li>
                            <li>Mission 5 - Mise en place d'une solution d'affichage dynamique</li>
                            <li>Mission 6 - Mise en place d'une solution de sauvegarde</li>
                            <li>Mission 7 - Mise en place d'un antivirus centralisé</li>
                            <li>Mission 8 - Outils de gestion de matériels et/ou salles</li>
                        </ul>
                    </div>
                    
                    <h3 class="projet-section-title">Les résultats obtenus</h3>
                    <div class="projet-link-list">
                        <a class="projet-link" href="https://docs.google.com/document/d/1SuHqzFXisUGfFR9UzPLuW7abqsRTJP6flEBFWFBYnoc/edit">- Devis matériel</a>
                        <a class="projet-link" href="https://docs.google.com/document/d/1RGn-GnkzhIpCnajE-8SNTanU3dScppR6lKnweTAIcN0/edit">- Feuille de route</a>
                        <a class="projet-link" href="https://docs.google.com/document/d/1M8_eYAEj7Mam35ZQ_FP0C2jXpV2d7bEolzCKZkdbvEQ/edit">- Guide installation ordinateur</a>
                        <a class="projet-link" href="https://docs.google.com/document/d/14tvGtLqfxDn6i-3OcDeim2JTj4s-2X4QkCahkPPdqaA/edit">- Création serveur</a>
                        <a class="projet-link" href="https://docs.google.com/document/d/1Owapq1aWa8TnVZGMdav6thQb8yGV2qAxfUODfpQuFJo/edit">- Installation partage photo</a>
                        <a class="projet-link" href="https://docs.google.com/document/d/1IT4qIH0Cj5rSn7dvIH48nbjo0axBoCMQQ2iV0DNJ29I/edit">- Rendu final</a>
                    </div>
                    
                    <h3 class="projet-section-title">Les difficultés rencontrées</h3>
                    <div class="projet-content">
                        <ul>
                            <li>Je n'avais jamais réalisé de missions comme celles-ci</li>
                            <li>L'utilisation d'un GLPI était nouveau</li>
                        </ul>
                    </div>
                    
                    <h3 class="projet-section-title">Les apports professionnels et personnels</h3>
                    <div class="projet-content">
                        <ul>
                            <li>Réalisation d'un travail en équipe</li>
                            <li>Utilisations de nouveaux outils</li>
                            <li>Acquisition de nouvelles compétences</li>
                        </ul>
                    </div>
                    
                    <h3 class="projet-section-title">Stack technique</h3>
                    <div class="stack-list">
                        <span class="stack-item">VMbase</span>
                        <span class="stack-item">Windows</span>
                    </div>
                    
                    <h3 class="projet-section-title">Les compétences validées</h3>
                    <div class="competences-box">
                        <strong>B1.1.* Gérer le patrimoine informatique</strong>
                        <ul>
                            <li>Recenser et identifier les ressources numériques</li>
                            <li>Exploiter des référentiels, normes et standards adoptés par le prestataire informatique</li>
                            <li>Mettre en place et vérifier les niveaux d'habilitation associés à un service</li>
                            <li>Vérifier les conditions de la continuité d'un service informatique</li>
                            <li>Gérer des sauvegardes</li>
                            <li>Vérifier le respect des règles d'utilisation des ressources numériques</li>
                        </ul>
                    </div>
                </section>
                
                <!-- Projet 2 -->
                <section id="sem2" class="projet-section">
                    <h2 class="projet-subtitle">Toiles solidaires (semestre 2)</h2>
                    
                    <h3 class="projet-section-title">Contexte & Objectifs</h3>
                    <div class="projet-content">
                        <p>Nous avons obtenu un contrat de réalisation pour une association qui souhaite publier une plateforme web pour mettre en relation des
                        artistes et des acheteurs/collectionneurs d'art. Le but principal est de promouvoir des œuvres associées à des événements ou des causes à
                        défendre et de récolter des fonds grâce à la vente des œuvres d'art.</p>
                        
                        <p>La plateforme permet à des artistes de décrire les œuvres qu'ils souhaitent vendre et aux curieux ou acheteurs de consulter des descriptions et
                        de réserver les œuvres qu'ils souhaitent acquérir. Le site n'offre pas de transaction en ligne mais simplement une réservation.</p>
                    </div>
                    
                    <h3 class="projet-section-title">Les étapes de réalisation</h3>
                    <div class="projet-link-list">
                        <a class="projet-link" href="https://docs.google.com/document/d/1iOL_7CZa_-4ux5EHl9pLqIuhgQq56Hk7/edit#heading=h.gjdgxs">1) Prise de connaissance du sujet</a>
                        <a class="projet-link" href="img/equipe.png">2) Constitution des équipes</a>
                        <a class="projet-link" href="img/membres.png">3) Création du dépôt GitLab</a>
                        <a class="projet-link" href="https://docs.google.com/document/d/1uJ8t48UDWsXrP8VcKZHxZsvFYOsCpJuv/edit">4) Édition de la première version de documentation</a>
                        <a class="projet-link" href="img/membres.png">5) Intégration des autres membres au projet GitHub</a>
                        <a class="projet-link" href="img/tickets.png">6) Création du suivi de projet</a>
                        <a class="projet-link" href="img/palette.png">7) Charte graphique dans Figma puis dans le projet</a>
                        <a class="projet-link" href="https://www.figma.com/design/HPpjCvubqfj74PJLE2wWSC/site-ASPIN?node-id=0-1&t=u9Hn3AXZZgWa2Lun-0">8) Composants</a>
                        <a class="projet-link" href="https://www.figma.com/design/HPpjCvubqfj74PJLE2wWSC/site-ASPIN?node-id=0-1&t=u9Hn3AXZZgWa2Lun-0">9) Arborescence du site</a>
                        <a class="projet-link" href="http://etu.bts-malraux72.net/~g.guery/aspin/">10) Maquette de la page d'accueil</a>
                        <a class="projet-link" href="https://gitlab.bts-malraux72.net/gabriel.guery/ap-slam-aspin">11) Fichiers et documentation</a>
                    </div>
                    
                    <h3 class="projet-section-title">Les outils utilisés</h3>
                    <div class="projet-link-list">
                        <a class="projet-link" href="https://www.figma.com/">- Figma</a>
                        <a class="projet-link" href="https://code.visualstudio.com/">- Visual Studio Code</a>
                        <a class="projet-link" href="https://about.gitlab.com/fr-fr/">- GitLab</a>
                        <span class="projet-link">- Serveur du lycée</span>
                    </div>
                    
                    <h3 class="projet-section-title">Les résultats obtenus</h3>
                    <div class="projet-link-list">
                        <a class="projet-link" href="https://www.figma.com/design/HPpjCvubqfj74PJLE2wWSC/site-ASPIN?node-id=0-1&t=Qqv5f1tdQcxrWCJ4-0">- Maquette du site web</a>
                        <a class="projet-link" href="http://etu.bts-malraux72.net/~g.guery/aspin/">- Site web</a>
                    </div>
                    
                    <h3 class="projet-section-title">Les difficultés rencontrées</h3>
                    <div class="projet-content">
                        <ul>
                            <li>La récupération des données en PHP pour les mettre dans la base de données</li>
                            <li>La connexion au site web avec les mots de passe de la base de données</li>
                        </ul>
                    </div>
                    
                    <h3 class="projet-section-title">Les apports professionnels et personnels</h3>
                    <div class="projet-content">
                        <ul>
                            <li>Réalisation d'un projet en groupe</li>
                            <li>Utilisation d'une base de données dans un site web</li>
                            <li>Coordination des étapes entre coéquipiers avec GitLab</li>
                        </ul>
                    </div>
                    
                    <h3 class="projet-section-title">Stack technique</h3>
                    <div class="stack-list">
                        <span class="stack-item">HTML</span>
                        <span class="stack-item">CSS</span>
                        <span class="stack-item">PHP</span>
                        <span class="stack-item">SQL</span>
                    </div>
                    
                    <h3 class="projet-section-title">Les compétences validées</h3>
                    <div class="competences-box">
                        <strong>B1.3.1 Participer à la valorisation de l'image de l'organisation sur les médias numériques en tenant compte du cadre juridique et des enjeux économiques</strong><br>
                        <strong>B1.3.3 Participer à l'évolution d'un site Web exploitant les données de l'organisation</strong><br>
                        <strong>B1.4.1 Analyser les objectifs et les modalités d'organisation d'un projet</strong><br>
                        <strong>B1.5.2 Réaliser les tests d'intégration et d'acceptation d'un service</strong>
                    </div>
                </section>
                
                <div class="other-projects">
                    <h2 class="projet-section-title">Autres projets</h2>
                    <div class="projects-grid">
                        <a class="project-card" href="../portefolio/alternance.php">
                            <h3>Portfolio</h3>
                            <p>Mon portfolio personnel</p>
                        </a>
                        <a class="project-card" href="../stage1erann/stagun.php">
                            <h3>Stage 1ère année BTS</h3>
                            <p>Expérience en entreprise</p>
                        </a>
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 3rem;">
                    <a href="https://github.com/Gabricode5/Porte-Folio-V1" class="projet-link" style="display: inline-block; padding: 0.75rem 1.5rem; border-radius: var(--border-radius); background-color: var(--light-accent); color: white; text-decoration: none; font-weight: 600;">
                        Repository GitHub
                    </a>
                </div>
            </div>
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
    </div>
    
    <script src="../../../main.js"></script>
</body>
</html>