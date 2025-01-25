<?php  
include '../../../lib/common.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../../style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300..700&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300..700&family=Quicksand:wght@300..700&display=swap"
        rel="stylesheet">
    <title>Stage 1ère année de BTS</title>
</head>

<body class="light-theme">
    <header>
        <div class="gg"><a class="gg" href="../../../index.php">G</a></div>
            <div class="Groupe-titre">
                <div class="NOM-projet">Stage 1ère année de BTS</div>
                <!--<img class="Img" src="img/2.png">-->
                <div class="droit">
                    <div class="Raison">Stage</div>
                    <div class="Date">21 Mai - 21 Juin 2024</div>
                </div>
            </div>
        <?php include '../../../inc/barre.php'; ?>
    </header>
    <div class="mainfoot">
    <main>
        <!--<div class="DET_STA">-->
            <div class="Details">
                <div class="Titre">DETAILS</div>
                <a class="resultat" href="#pres"><h3>1) PRESENTATION</h3></a>
                <a class="resultat" href="#1.1">1.1) Présentation de l'entreprise<br></a>
                <a class="resultat" href="#1.2">1.2) Présentation du service où je suis affecté<br></a>
                <a class="resultat" href="#Mis"><h3>2) MISSION</h3></a>
                <a class="resultat" href="#2.1">2.1) Contexte & objectif<br></a>
                <a class="resultat" href="#2.2">2.2) Les étapes de réalisation<br></a>
                <a class="resultat" href="#2.3">2.3) Les outils utilisés<br></a>
                <a class="resultat" href="#2.4">2.4) Les résultats obtenus<br></a>
                <a class="resultat" href="#2.5">2.5) Les difficultés rencontrées<br></a>
                <a class="resultat" href="#2.6">2.6) Les apports professionnels et personnels<br></a>
                <a class="resultat" href="#cv"><h3>3) COMPETENCES VALIDEES</h3></a>
            </div>
        <!--</div>-->
        <div class="Contexte">
            <div id="pres">
                <div class="Titre">1) PRESENTATION</div>
                    <div id="1.1">
                        <h3>1.1) Présentation de l'entreprise</h3><br>
                            Je suis actuellement en stage au sein du Groupement de la Gendarmerie Départementale de la Sarthe,<br>
                            plus précisément dans la Section Opérationnelle de Lutte Contre les Cybermenaces (SOLC).<br><br>

                            La gendarmerie se charge de plusieurs missions essentielles, notamment :<br>
                            - le maintien à l’ordre public<br>
                            - la sécurité routière<br>
                            - la lutte contre la criminalité<br>
                            - la surveillance et protection des zones rurales<br>
                            - les opérations de secours et d’assistance<br><br><br>
                    </div>

                    <div id="1.2">
                        <h3>1.2) Présentation du service où je suis affecté</h3><br>
                            Je suis en stage à la SOLC avec l'équipe de la SIC (Systèmes d’Information et de Communication)<br>
                            qui fait partie de la Brigade Départementale de Renseignements et d’Investigations Judiciaires de la
                            Sarthe.<br><br>

                            Les techniciens de la SIC assurent au quotidien le maintien en condition opérationnelle des systèmes de : <br>
                            - communication<br>
                            - réseau<br>
                            - téléphonie<br>
                            - radio<br>
                            - informatique<br><br>

                            L’équipe est composée de 8 personnes: 1 major, 1 adjudant-chef, 5 adjudants et 1 gendarme adjoint
                            volontaire.<br><br><br>
                    </div>
            </div>


            <div id="Mis">
                <div class="Titre">2) MISSION</div>
                    <div id="2.1">
                        <h3>2.1) Contexte & Objectif</h3>
                        Dans le cadre de leur travail, les techniciens de la SIC assurent le suivi et la gestion<br>
                        des cartes SIM du groupement de gendarmerie départementale.<br><br>
                        Actuellement, cette tâche est gérée via un fichier Excel qui contient de nombreuses informations telles que
                        :<br>
                        - le numéro de carte SIM<br>
                        - le numéro de ligne mobile<br>
                        - le code PUK<br>
                        - l'IMEI / IMEI 2<br>
                        - le prénom<br>
                        - le nom<br>
                        - le nigend<br>
                        Plus de 670 cartes SIM sont utilisées au GGD.<br><br>

                        Les problèmes rencontrés sont :<br>
                        - la recherche à l'intérieur du fichier car elle se fait avec des ctrl+f.<br>

                        - le maintien à jour du fichier (Certaines données du fichier Excel étaient manquantes ou fausses).<br>

                        - le fichier excel n’est pas concourant (c’est à dire que si un gendarme ouvre le fichier Excel, les autres
                        utilisateurs l'ouvrent en mode lecture seule).<br><br>

                        C’est pour cela que dans le cadre de mon stage, les techniciens de la SIC m'ont demandé de créer une
                        application web avec une base de données<br>
                        pour faciliter la gestion des cartes SIM du groupement de gendarmerie départementale,<br>
                        en utilisant les données de leur fichier Excel et en respectant les demandes du cahier des charges.<br><br>
                    </div>

                    <div id="2.2">
                        <h3>2.2) Les étapes de réalisation<br></h3>
                            <a class="resultat" href="https://drive.google.com/file/d/1zQu4xGPbSKwSJJgLMYT6faqPpZdiDB49/view">1) Prise
                                de connaissance du cahier des charges<br></a>
                            <a class="resultat"
                                href="https://docs.google.com/document/d/1QZnf6i0D85NBdS_WcYYjgQ9IUJmnt4_8D3trF5kMj_c/edit">2)
                                Reformulation du cahier des charges<br></a>
                            <a class="resultat" href="../stage1erann/img/fichier Excel.png">3) Etude du fichier Excel<br></a>
                            <a class="resultat"
                                href="https://app.diagrams.net/#G1EnU8gp7HHksnpzKOUTH7iv-5CZJtiGGm#%7B%22pageId%22%3A%22C5RBs43oDa-KdzZeNtuy%22%7D">4)
                                Réalisation du schéma de la base de données<br></a>
                            <a class="resultat"
                                href="https://www.figma.com/design/FEpGxyRIdFHq1TsUi1zaQQ/Maquette-Gendarmerie?node-id=0-1&t=Do5BnJPcnQnI8d0K-0">5)
                                Réalisation de la maquette et du déroulé du futur site web<br></a>
                            <a class="resultat"
                                href="https://docs.google.com/document/d/1JDLAE8Qj74brfUYZMFgMIO-_76BB-yUtswtjAy9Qxa4/edit">6)
                                Réalisation de la structure de la base de données (1-Création de base de données en terminal)<br></a>
                            7) Reprise des données<br>
                            <a class="resultat"
                                href="https://docs.google.com/document/d/1JDLAE8Qj74brfUYZMFgMIO-_76BB-yUtswtjAy9Qxa4/edit">8)
                                Vérification et intégration des données (2.1-Vérification de concordance entre les tables et le fichier
                                Excel)<br></a>
                            <a class="resultat"
                                href="https://docs.google.com/document/d/1JDLAE8Qj74brfUYZMFgMIO-_76BB-yUtswtjAy9Qxa4/edit">9)
                                Correction des erreurs (2-Vérification / correction des erreurs)<br></a>
                            <a class="resultat"
                                href="https://docs.google.com/document/d/1JDLAE8Qj74brfUYZMFgMIO-_76BB-yUtswtjAy9Qxa4/edit">10)
                                Réflexion des requêtes pour l'application web (3-Requêtes types d'interrogation pour la base de données
                                pour l'application web)<br><br></a>
                            Je me suis arrêté là par manque de temps car la base de données était complexe et m'a pris beaucoup de
                                temps.<br>
                                Je n'ai pas pu réaliser ces étapes du projets :<br><br>
                            11) Création des pages HTML/PHP et CSS<br>
                            12) Réalisation de la programmation objet (MVC)
                            <div class="schgend">
                                <h3>Architecture de l'interface graphique (MVC) :<br></h3>
                                <img class="schem" src="img/schéma_sii.png"><br><br><br>
                            </div>
                    </div>

                    <div id="2.3">
                        <h3>2.3) Les outils utilisés<br></h3>
                            <a class="resultat" href="https://app.diagrams.net/">- Draw.io</a>pour le schéma de la base
                            de données, qui est un logiciel de dessin graphique que j'ai déjà utilisé en cours.<br><br>
                            <a class="resultat" href="https://www.figma.com/fr-fr/?context=confirmLocalePref">-
                                    Figma</a>pour le visuel du site web, qui est un outil de conception d’interface utilisateur
                            (UI) et d’expérience utilisateur (UX), que j'ai également utilisé en cours.<br><br>
                            On m’a mis à disposition mon nouvel environnement de travail : un serveur local GendBuntu 22.04 sur lequel était
                                installé :<br><br>
                            - MariaDB 2.4.52 <br> Un système de gestion de base de données édité sous licence GPL.<br><br>
                            - phpMyAdmin 5.1.1 <br> Une application web qui permet de gérer les bases de données MySQL et MariaDB
                            via une interface graphique.<br><br>
                    </div>


                    <div id="2.4">
                        <h3>2.4) Les résultats obtenus<br></h3>
                            <a class="resultat"
                                href="https://app.diagrams.net/#G1EnU8gp7HHksnpzKOUTH7iv-5CZJtiGGm#%7B%22pageId%22%3A%22C5RBs43oDa-KdzZeNtuy%22%7D">
                                - Maquette de la base de données<br></a>
                            <a class="resultat"
                                href="https://www.figma.com/design/FEpGxyRIdFHq1TsUi1zaQQ/Maquette-Gendarmerie?node-id=0-1&t=quXI5V4JWjDoDCgu-0">
                                - Maquette du site<br></a>
                            <a class="resultat" href="img/NEOvide.sql" download="img/NEOvide.sql">- Base de données<br></a>
                            <a class="resultat"
                                href="https://docs.google.com/document/d/1JDLAE8Qj74brfUYZMFgMIO-_76BB-yUtswtjAy9Qxa4/edit">- Requettes sql<br><br></a>
                    </div>

                    <div id="2.5">
                        <h3>2.5) Les difficultés rencontrées</h3>
                            - La compréhension de l'objectif<br>
                            - La compréhension de l'utilisation des clés primaires et secondaires<br>
                            - Les doublons de mes données<br>
                            - Le format des dates lors de l'importation<br>
                            - Les caractères en trop pour le code unité<br>
                            - Les caractères manquants pour le numéro de ligne et le code PUK<br>
                            - La gestion du temps<br><br>
                    </div>

                    <div id="2.6">
                        <h3>2.6) Les apports professionnels et personnels</h3>
                            - La mise en pratique et l'approfondissement des connaissances acquises<br>
                            - Une nouvelle réflexion face à des problèmes<br>
                            - La participation à un projet concret<br>
                            - L'apprentissage du fonctionnement interne d’une entreprise<br>
                            - La gestion de projet<br><br>
                    </div>
            </div>

                <div id="cv">
                    <h3>3) Les compétences validées</h3>
                        <strong>B1.2.3 Collecter, suivre et orienter des demandes</strong>
                        <a class="resultat" href="https://docs.google.com/document/d/13ugIv0F8mu3yBNxSSeg6PUOCi1nxMDK5ZvJM_kumiB0/edit">Transformation d'une feuille Excel en une base de données</a><br>

                        <strong>B1.4.1 Analyser les objectifs et les modalités d’organisation d'un projet</strong>
                        <a class="resultat" href="https://docs.google.com/document/d/1QZnf6i0D85NBdS_WcYYjgQ9IUJmnt4_8D3trF5kMj_c/edit">Réécriture du cahier des charges.</a><br><br>
                </div>
        </div>
    </main>
    <footer>
        <div id="projets">
            <h1 class="Titre">AUTRES PROJETS</h1>
            <div class="tout_carte">
                <div class="carte">
                    <h1 class="Titre-Projet">
                        <a class="Projet" href="../portefolio/alternance.php">
                            portfolio
                        </a>
                    </h1>
                </div>
                <div class="carte">
                    <h1 class="Titre-Projet">
                        <a class="Projet" href="../projunerannee/prjun.php">
                            projet 1ère année BTS
                        </a>
                    </h1>
                </div>
            </div>
        </div>
    </footer>
    </div>
    <script src="../../../main.js"></script>
</body>

</html>