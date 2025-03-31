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
            <h1 class="section-title">PMB Services - SAV</h1>
            <div class="project-meta">
                <div class="project-role">Alternance : </div>
                <div class="project-date">2ème année BTS SIO</div>
            </div>
            <div class="project-content">
                <div class="project-section">
                    <h2 id="1.1">Contexte & Objectifs</h2>
                    <p>J'effectue mon alternance au sein de l'entreprise PMB Services qui édite et développe PMB, un outil de référence de gestion documentaire 100 % libre.</p>
                    <p><strong>15 juillet - début janvier :</strong> En tant que membre du Pôle SAV, je suis chargé de répondre aux demandes des clients concernant les services qu'ils ont acquis. Cela inclut la gestion des demandes, des questions techniques ou des besoins d’assistance.</p>
                </div>
                <img src="http://etu.bts-malraux72.net/~g.guery/Portfolio/tout/projet/portefolio/img/internPmbService.png" width="1100" height="500" style="border: none;">Schéma structure interne de l'entreprise</img>
                <img src="http://etu.bts-malraux72.net/~g.guery/Portfolio/tout/projet/portefolio/img/bddpmb.png" width="1100" height="500" style="border: none;">Schéma relationnelles base de données PMB</img>
                <div class="project-section">
                    <h2 id="1.2">Les outils utilisés</h2>
                    <ul>
                        <li>MyPMB : C'est la plateforme de gestion des demandes sous forme de tickets de PMB Services.</li>
                        <li>PMBpro : C'est le logiciel vendu par PMB Services auquel on peut accéder à distance pour la plupart des clients.</li>
                        <li>PhpMyAdmin : cela m'est utile pour créer des requêtes préparées pour les clients (exemple : Pouvez-vous me donner le nombre de lecteurs ayant emprunté un livre en 2024 ?).</li>
                    </ul>
                    <p>Tous les matins, après une réunion avec le pôle SAV où l'on se répartit les demandes créées la veille par les clients, je traite les demandes par ordre de priorité en fonction de leur urgence. Ensuite, je fixe, si nécessaire, un rendez-vous téléphonique avec le client si sa demande manque de précision. Enfin, je réponds à la demande du client ou je l'oriente vers le service compétent, comme le pôle commercial, le pôle programmation ou le pôle webdesign.</p>
                </div>
                <div class="project-section">
                    <h2 id="1.3">Les compétences validées</h2>
                    <div class="skills-cards">
                        <div class="skill-card">
                            <a class="resultat" href="https://docs.google.com/spreadsheets/d/1RHcQo03ZScq_BdqxHdEDjWzQ_a-pShRR/edit?gid=356957135#gid=356957135">
                                <strong>B1.2 Réponse aux incidents et aux demandes d’assistance et d’évolution</strong>
                                    <ul>
                                        <li>Traiter les demandes concernant les applications</li>
                                        <li>Collecter, suivre et orienter des demandes</li>
                                    </ul>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section><br>

        <section class="project-details">
            <h1 class="section-title">PMB Services - DEV</h1>
            <div class="project-meta">
                <div class="project-role">Alternance : </div>
                <div class="project-date">2ème année BTS SIO</div>
            </div>
            <div class="project-content">
                <h2>SAV</h2>
                <div class="project-section">
        <h2 id="1.1">Développement d'une Application Web Intégrant l'IA pour l'Exploitation des Bases de Connaissances Internes</h2>
        <p><strong>Objectif :</strong></p>
        <p>L'objectif principal de ce projet est de créer un outil d'aide au diagnostic et de recherche d'information, destiné à soutenir l'assistance technique et à faciliter l'accès aux connaissances pour tous les collaborateurs au sein de la structure.</p><br>
        
        <p><strong>Contexte :</strong></p>
        <p>L'objectif principal de ce projet est de développer une application web intégrant l'intelligence artificielle (IA) pour exploiter les informations de la bases de connaissances MyPMB, l'outil de gestion des tickets de l'entreprise PMB Services. En centralisant et en analysant les informations stockées, telles que les résolutions de problèmes et les données clients, cette application vise à fournir un outil d'aide au diagnostic et de recherche d'information. Cela permettra d'améliorer l'efficacité de l'assistance technique et de faciliter l'accès aux connaissances pour tous les collaborateurs, contribuant ainsi à une meilleure prise de décision et à une résolution plus rapide des incidents.</p><br>
        
        <p><strong>Fonctionnalités Clés :</strong></p>
        <ul>
            <li><strong>Aide au Diagnostic :</strong> pour analyser les symptômes ou les descriptions de problèmes et proposer des diagnostics possibles.</li>
            <li><strong>Recherche d'Information :</strong> une recherche rapide et efficace dans les bases de connaissances internes. "plus rapide que la recherche dans MyPMB"</li>
            <li><strong>Aide à la Rédaction :</strong> Aide à la rédaction d'une réponse permettant de présenter le fonctionnement d'un outil à un client, Correction de message.</li>
        </ul><br>
        
        <p><strong>Compétences Mobilisées :</strong></p>
        <ul>
            <li><strong>Manipulation et Intégration de l'IA via des APIs:</strong>
                <ul>
                    <li>Intégration de Mistral Embedding : pour enrichir les capacités d'analyse sémantique et de traitement des données textuelles</li>
                    <li>Intégration de Mistral GenText pour automatiser la génération de contenu textuel cohérent et pertinent</li>
                </ul>
            </li>
            <li><strong>Gestion de Bases de Données :</strong>
                <ul>
                    <li>Conception et mise en place d'une bases de données relationnelles avec MySQL.</li>
                </ul>
            </li>
            <li><strong>Développement Logiciel :</strong>
                <ul>
                    <li>Back-End : il a été programmé en PHP et JSON.</li>
                    <li>Front-end : il a été programmé en PHP et laravel</li>
                </ul>
            </li>
        </ul><br>
        
        <p><strong>Avantages Attendus :</strong></p>
        <ul>
            <li><strong>Amélioration de l'Efficacité :</strong>
                <ul>
                    <li>Réduction du temps pour diagnostiquer les problèmes et trouver des informations pertinentes.</li>
                    <li>Augmentation de la productivité des collaborateurs grâce à un accès facilité aux connaissances internes.</li>
                </ul>
            </li>
            <li><strong>Accessibilité :</strong>
                <ul>
                    <li>Accessibilité de outil à tous les collaborateurs via une application web.</li>
                    <li>Interface utilisateur conviviale pour une adoption rapide et facile, quel que soit leur niveau de compétence technique.</li>
                </ul>
            </li>
        </ul>
    </div><br>
    <img src="http://etu.bts-malraux72.net/~g.guery/Portfolio/tout/projet/portefolio/img/ApplicationwebIa.png" width="1100" height="500" style="border: none;">Schéma architecture de l'application web</img>
    <div class="subsection">
        <h3>Réalisations</h3>
        <div class="skills-cards">
            <div class="skill-card">
                <a class="resultat" href="http://etu.bts-malraux72.net/~g.guery/Portfolio/tout/projet/portefolio/img/cahier%20des%20charges%20fonctionnel.pdf">
                    <strong>Cahier des charges fonctionnel</strong>
                </a>
            </div>
            <div class="skill-card">
                <a class="resultat" href="http://etu.bts-malraux72.net/~g.guery/Portfolio/tout/projet/portefolio/img/diagramclass.png">
                    <strong>Diagram de class</strong>
                </a> 
            </div>
        </div>
    </div>

                <div class="project-section">
                    <h2 id="1.2">Les outils utilisés</h2>
                    <ul>
                        <li>MyPMB : C'est la plateforme de gestion des demandes sous forme de tickets de PMB Services.</li>
                        <li>Visual Studio Code : logiciel pour développer l'application web</li>
                        <li>PhpMyAdmin : cela m'est utile pour créer des requêtes préparées pour les clients.</li>
                        <li>Beesbusy : Outil de gestion de tâches et de collaboration.</li>
                    </ul>
                </div><br>
                <div class="project-section">
                    <h2 id="1.3">Les compétences validées</h2>
                    <div class="skills-cards">
                        <div class="skill-card">
                            <a class="resultat" href="https://docs.google.com/spreadsheets/d/1RHcQo03ZScq_BdqxHdEDjWzQ_a-pShRR/edit?gid=356957135#gid=356957135"><strong>B1.3.3 Participer à l’évolution d’un site Web exploitant les données de l’organisation</strong></a>
                        </div>
                        <div class="skill-card">
                            <a class="resultat" href="https://docs.google.com/spreadsheets/d/1RHcQo03ZScq_BdqxHdEDjWzQ_a-pShRR/edit?gid=356957135#gid=356957135">
                                <strong>B1.4 Travail en mode projet</strong>
                                        <ul>
                                            <li>Analyser les objectifs et les modalités d’organisation d'un projet</li>
                                            <li>Planifier les activités</li>
                                        </ul>
                            </a>
                        </div>
                        <div class="skill-card">
                            <a class="resultat" href="https://docs.google.com/spreadsheets/d/1RHcQo03ZScq_BdqxHdEDjWzQ_a-pShRR/edit?gid=356957135#gid=356957135">
                                <strong>B1.5 Mettre à disposition des utilisateurs un service informatique</strong>
                                        <ul>
                                            <li>Déployer un service</li>
                                            <li>Réaliser les tests d’intégration et d’acceptation d’un service</li>
                                            <li>Accompagner les utilisateurs dans la mise en place d’un service</li>
                                        </ul>
                            </a>
                        </div>
                    </div>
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