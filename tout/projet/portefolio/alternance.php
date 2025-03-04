<?php include '../../../lib/common.php';?>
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
    <title>Alternance</title>
</head>

<body class="light-theme">
    <header>
        <div class="gg"><a class="gg" href="../../../index.php">G</a></div>
            <div class="Groupe-titre">
                <div class="NOM-projet">PMB Services</div>
                <div class="droit">
                    <div class="Raison">Alternance</div>
                    <div class="Date">2ème année BTS SIO</div>
                </div>
            </div>
            <?php include '../../../inc/barre.php'; ?>
    </header>
    <div class="mainfoot">
    <main>
        <div class="DET_STA">
            <div class="Details">
                <div class="Titre">DETAILS</div>
                <a class="resultat" href="#1.1">1.1) Contexte & Objectifs<br></a>
                <a class="resultat" href="#1.2">1.2) Les étapes de réalisation<br></a>
                <a class="resultat" href="#1.3">1.3) Les outils utilisés<br></a>
                <a class="resultat" href="#1.4">1.4) Les compétences validées<br></a>
            </div>
            <div class="Stack">
                <div class="Titre">STACK</div>
                <ul>
                    <li>MySql</li>
                    <li>XML</li>
                    <li>PHP</li>
                </ul>
            </div>
        </div>
        <div class="Contexte">
            <div id="1.1">
                <h3>1.1) Contexte & Objectifs</h3>
                J'effectue mon alternance au seins de l'entreprise PMB Services qui édite et développe PMB, un outil de référence de gestion documentaire 100 % libre<br><br>

                <strong>15 juillet - début janvier :</strong><br>
                En tant que membre du Pôle SAV, je suis chargé de répondre aux demandes des clients concernant les services qu'ils ont acquis. Cela inclut la gestion des demandes, des questions techniques ou des besoins d’assistance.<br><br>
            </div>


            <div id="1.2">
                <h3>1.2) Les outils utilisés</h3>
                - MyPMB : C'est la plateforme de gestion des demandes sous forme de tickets de PMB Services<br>
                - PMBpro : C'est le logiciel vendu par PMB Services auquel on peut accéder à distance pour la plupart des clients.<br>
                - PhpMyAdmin : cela m'est utile pour créer des requêtes préparées pour les clients (exemple : Pouvez-vous me donner le nombre de lecteurs ayant emprunté un livre en 2024 ?).<br><br><br>
                Tous les matins, après une réunion avec le pôle SAV où l'on se répartit les demandes créées la veille par les clients, je traite les demandes par ordre de priorité en fonction de leur urgence. Ensuite, je fixe, si nécessaire, un rendez-vous téléphonique avec le client si sa demande manque de précision. Enfin, je réponds à la demande du client ou je l'oriente vers le service compétent, comme le pôle commercial, le pôle programmation ou le pôle webdesign.<br>
            </div>

            <div id="1.3">
                <h3>1.3) Les compétences validées</h3>
                <a class="resultat" href="https://docs.google.com/spreadsheets/d/1RHcQo03ZScq_BdqxHdEDjWzQ_a-pShRR/edit?gid=356957135#gid=356957135"><strong>B1.2.2 Traiter les demandes concernant les applications</strong><br>
                <a class="resultat" href="https://docs.google.com/spreadsheets/d/1RHcQo03ZScq_BdqxHdEDjWzQ_a-pShRR/edit?gid=356957135#gid=356957135"><strong>B1.2.3 Collecter, suivre et orienter des demandes</strong></a><br><br><br><br>
            </div>
                
        </div>
    </main>
    <footer>
        <div id="projets">
            <h1 class="Titre">AUTRES PROJETS</h1>
            <div class="tout_carte">
                <div class="carte">
                    <h1 class="Titre-Projet">
                        <a class="Projet" href="../projunerannee/prjun.php">
                            Projet 1er année BTS
                        </a>
                    </h1>
                </div>
                <div class="carte">
                    <h1 class="Titre-Projet">
                        <a class="Projet" href="../stage1erann/stagun.php">
                            Stage 1er année BTS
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