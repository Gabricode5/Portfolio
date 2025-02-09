<?php include 'lib/common.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300..700&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300..700&family=Quicksand:wght@300..700&display=swap"
        rel="stylesheet">
    <title>Gabriel Guery</title>
</head>

<body class="light-theme">
    <header>
        <div class="gg"><a class="gg" href="index.php">G</a></div>
        <!--<div class="Logo"><a href="index.php"><img src="tout/img/logo.png"></a></div>-->
        <div class="Ancre-a">
            <a class="catégorie-a" href="#projets-a">Projets</a>
            <a class="catégorie-a" href="#about-a">Compétences</a>
            <a class="catégorie-a" href="#Veille-a">Mes veilles</a>
            <!--<a class="catégorie-a" href="#Me-a">À propos</a>-->
        </div>
        <?php include 'inc/barre.php'; ?>
    </header>
    <main class="compteneurprincipal">
        <section class="un-er-a">
            <div class="Welcome-a">
                <h1 class="visually-hidden-a">Portfolio Gabriel Guery - Développeur Frontend</h1>
                <h2 class="Grand-Titre-a">Bonjour, je m'appelle<br>Gabriel</h2>
                <div class="Contact-a">
                    <a href="https://github.com/Gabricode5" class="Contact-a">GitHub</a>
                    <a href="https://www.linkedin.com/in/gabriel-guery-245717290/" class="Contact-a">Linkedin</a>
                    <a href="mailto:gabriel.guery10@gmail.com" class="Contact-a">Mail</a>
                    <a href="tout/img/CV_GABRIEL.pdf" /*download="CV_GABRIEL.pdf"*/ class="Contact-a">CV</a>
                </div>
            </div>
            <div class="moy-a">
                <!--<img src="tout/img/moi.png" alt="Ma photo" class="photo-a">-->
                "Fascinée par les nouvelles technologies et leur capacité à transformer le monde, je prépare actuellement un BTS SIO option SLAM (Solutions Logicielles et Applications Métiers).<br>
                Mon objectif est d’intégrer une école d’ingénieur pour me spécialiser en intelligence artificielle et en cybersécurité.<br>
                À travers ces domaines, je souhaite contribuer à des projets innovants et relever les défis technologiques de demain."
            </div>
        </section> 

        <section id="projets-a">
            <h2 class="Titre-a">Mes projets</h2>
            <div class="tout_carte-a">
                <a class="Projet-a" href="tout/projet/portefolio/alternance.php">
                    <div class="carte-a">
                        <h2 class="Titre-Projet-a">PMB Services</h2>
                    </div>
                </a>
                <a class="Projet-a" href="tout/projet/projunerannee/prjun.php">
                    <div class="carte-a">
                        <h2 class="Titre-Projet-a">Toiles Solidaires</h2>
                    </div>
                </a>
                <a class="Projet-a" href="tout/projet/stage1erann/stagun.php">
                    <div class="carte-a">
                        <h2 class="Titre-Projet-a">Gendarmerie Départementale de la Sarthe</h2>
                    </div>
                </a>
            </div>
        </section>

        <section id="about-a">
            <h2 class="Titre-a">Mes compétences</h2>
            <div class="Tableau_Skills-a">
                <div class="FE-a">Front-end</div>
                <div class="BE-a">Back-end</div>
                <div class="OT-a">Outils</div>
                <div class="FE-UN-a">
                    HTML5<br>CSS3<br>BootStrap
                </div>
                <div class="BE-UN-a">
                    My SQL<br>JavaScript<br>PHP
                </div>
                <div class="OT-UN-a">
                    Git<br>PgAdmin<br>Figma
                </div>
            </div>
            <div class="DCompetence-a">
                <a class="DC-text-a"
                    href="https://docs.google.com/spreadsheets/d/1RHcQo03ZScq_BdqxHdEDjWzQ_a-pShRR/edit#gid=356957135"
                    rel="Mon Dossier de compétences">Feuille de compétences</a>
            </div>
        </section>

        <section id="Veille-a">
            <h2 class="Titre-a">Mes veilles</h2>
            <div class="tout_carte-a">
                <a class="Projet-a" href="tout/Veille/cyber.php">
                    <div class="carte-a">
                        <h2 class="Titre-Projet-a">Veille cyber<h1>
                    </div>
                </a>
                <a class="Projet-a" href="tout/Veille/slam.php">
                    <div class="carte-a">
                        <h2 class="Titre-Projet-a">Veille SLAM</h2>
                    </div>
                </a>
            </div>
        </section>

        <!--<section id="Me-a">
            <h2 class="Titre-a">À propos</h2>
            <div class="contenue-a">
                <div class="img-a"><img src="tout/img/moi.png"></div>
                <div class="partiedroit-a">
                    <div class="text-Me-a">
                        <p>Bonjour,<br>
                            Je suis Gabriel Guery, en première année de<br>
                            BTS SIO, option SLAM, je suis passionnée par<br>
                            les nouvelles technologies et leur capacité à<br>
                            changer le monde.
                        </p>
                    </div>
                    <div class="antite-a">
                        <div class="Nom-a">
                            <div class="Classe-a">Nom :</div> Gabriel Guery
                        </div>
                        <div class="Job-a">
                            <div class="Classe-a">Travail :</div> Alternant
                        </div>
                        <div class="Age-a">
                            <div class="Classe-a">Age :</div> 19 Ans
                        </div>
                        <div class="Ville-a">
                            <div class="Classe-a">Ville :</div> Le Mans
                        </div>
                    </div>
                </div>
            </div>
            <div class="CV1-a">
                <a href="tout/img/CV_GABRIEL.pdf" download="CV_GABRIEL.pdf" class="CV-a">
                Télécharger mon CV
                </a><br><br>
            </div>
        </section>-->
    </main>
    <footer>
        <div class="custom-shape-divider-bottom-1738709479">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z" class="shape-fill"></path>
            </svg>
        </div>
        <!-- Texte du pied de page -->
        <div class="footer-text">
            © 2025 Gabriel Guery
        </div>
    </footer>
    <script src="main.js"></script>
</body>
</html>