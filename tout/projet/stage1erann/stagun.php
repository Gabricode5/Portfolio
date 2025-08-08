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
            <h1 class="section-title">Stage à la Gendarmerie Nationale</h1>
            <div class="project-meta">
                <div class="project-role">Stage</div>
                <div class="project-date">21 Mai - 21 Juin 2024</div>
            </div>

            <div class="project-content">
                <!-- Section Présentation -->
                <div class="project-section">
                    <h2>Présentation</h2>
                    <div class="subsection">
                        <h3>L'entreprise :</h3>
                        <p>Stage effectué au sein du Groupement de la Gendarmerie Départementale de la Sarthe, dans la Section Opérationnelle de Lutte Contre les Cybermenaces (SOLC).</p>
                        <p><strong>Missions principales de la gendarmerie :</strong></p>
                        <ul>
                            <li>Maintien de l'ordre public</li>
                            <li>Sécurité routière</li>
                            <li>Lutte contre la criminalité</li>
                            <li>Surveillance et protection des zones rurales</li>
                            <li>Opérations de secours et d'assistance</li>
                        </ul>
                    </div><br>

                    <div class="subsection">
                        <h3>Le service :</h3>
                        <p>Intégration à la SOLC au sein de l'équipe SIC (Systèmes d'Information et de Communication), composée de 8 personnes.</p>
                        <p>Les techniciens assurent la <strong>maintenance des systèmes de :</strong></p>
                        <ul>
                            <li>Communication</li>
                            <li>Réseau</li>
                            <li>Téléphonie</li>
                            <li>Radio</li>
                            <li>Informatique</li>
                        </ul><br>
                        <!--<img src="https://etu.bts-malraux72.net/~g.guery/Portfolio/tout/projet/stage1erann/img/schemasii.png" alt="Gendarmerie" class="resultat">Schéma du SII</p>-->
                        <div class="skill-card">
                            <a class="resultat" href="https://etu.bts-malraux72.net/~g.guery/Portfolio/tout/projet/stage1erann/img/schemasii.png">
                                <strong>Schéma du SII</strong>
                            </a>
                        </div>
                    </div>
                </div><br>

                <!-- Section Mission -->
                <div class="project-section">
                    <h2>Mission</h2>
                    <div class="subsection">
                        <h3>Contexte & Objectif :</h3>
                        <p>Création d'une application web avec base de données pour la gestion des cartes SIM du groupement (plus de 670 cartes), en remplacement d'un fichier Excel existant.</p>
                        <p>Problématiques initiales :</p>
                        <ul>
                            <li>Recherche inefficace (utilisation de CTRL+F)</li>
                            <li>Difficultés de mise à jour des données</li>
                            <li>Absence d'accès concurrent au fichier</li>
                        </ul>
                    </div>
                </div><br>

                <div class="project-section">
                    <h2>Outils utilisés :</h2>
                    <ul>
                        <li><strong>Excel :</strong> Utilisé pour stocker les informations sur les cartes SIM avant la création de l'application web.</li>
                        <li><strong>Draw.io :</strong> Utilisé pour la conception des schémas de base de données.</li>
                        <li><strong>Figma :</strong> Utilisé pour la conception et la réalisation du schéma de l'application web.</li>
                        <li><strong>MySQL :</strong> Utilisé pour la gestion de la base de données des cartes SIM.</li>
                        <li><strong>SQL :</strong> Utilisé pour écrire les requêtes permettant de manipuler et interroger les données dans la base.</li>
                    </ul>
                </div><br>
                
                <div class="project-section">
                    <div class="subsection">
                        <h3>Réalisations :</h3>
                        <div class="skills-cards">
                            <div class="skill-card">
                                <a class="resultat" href="https://drive.google.com/file/d/1zQu4xGPbSKwSJJgLMYT6faqPpZdiDB49/view">
                                    <strong>Cahier des charges</strong>
                                </a>
                            </div>
                            <div class="skill-card">
                                <a class="resultat" href="https://etu.bts-malraux72.net/~g.guery/Portfolio/tout/projet/stage1erann/img/schema_bdd.png">
                                    <strong>Schéma base de données</strong>
                                </a>
                            </div>
                            <div class="skill-card">
                                <a class="resultat" href="https://etu.bts-malraux72.net/~g.guery/Portfolio/tout/projet/stage1erann/img/maquette_figma.pdf">
                                    <strong>Maquette Figma</strong>
                                </a>
                            </div>
                        </div>
                    </div>
                </div><br>

                <div class="project-section">
                    <h2>Ressenti Personnel :</h2>
                    <p>Ce stage a été une expérience très enrichissante. Travailler au sein de la Gendarmerie Nationale m'a permis de découvrir un environnement professionnel structuré et de mieux comprendre les attentes d'une organisation publique.</p>
                    <p><strong>Ce que cela m'a apporté :</strong></p>
                    <ul>
                        <li>Une meilleure compréhension de la gestion des données et des outils nécessaires pour répondre aux besoins spécifiques des utilisateurs.</li>
                        <li>Le développement de mes compétences en création de bases de données.</li>
                        <li>Une expérience concrète de travail en autonomie.</li>
                        <li>Une prise de conscience de l'importance de la sécurité des données dans un contexte sensible.</li>
                    </ul>
                    <p>En résumé, ce stage m'a permis de renforcer mes compétences techniques et de mieux appréhender les enjeux d'un projet dans un cadre professionnel exigeant.</p>
                </div><br>

                <!-- Section Compétences -->
                <div class="project-section">
                    <h2>Compétences validées :</h2>
                    <div class="skills-cards">
                        <div class="skill-card">
                            <a href="https://docs.google.com/document/d/13ugIv0F8mu3yBNxSSeg6PUOCi1nxMDK5ZvJM_kumiB0/edit">
                                <strong>B1.2.3 Collecter, suivre et orienter des demandes</strong>
                            </a>
                        </div>
                        <div class="skill-card">
                            <a href="https://docs.google.com/document/d/1QZnf6i0D85NBdS_WcYYjgQ9IUJmnt4_8D3trF5kMj_c/edit">
                                <strong>B1.4.1 Analyser les objectifs et les modalités d'organisation d'un projet</strong>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="related-projects">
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
                        <div class="card-hover">Classificateur d’images avec IA</div>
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