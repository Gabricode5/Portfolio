<?php include '../../lib/common.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300..700&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300..700&family=Quicksand:wght@300..700&display=swap"
        rel="stylesheet">
    <title>Veille SLAM</title>
</head>

<body class="light-theme">
    <header>
        <div class="gg"><a class="gg" href="../../index.php">G</a></div>
            <?php include '../../inc/barre.php'; ?>
    </header>
    <div class="mainfoot">
    <main>
        <div class="Details">
            <div class="Titre">Veille Cyber</div>
            <a class="resultat" href="#1.1">1.1) Les outils utilisés<br></a>
            <a class="resultat" href="#1.2">1.2) Les thèmes suivis<br></a>
        </div>
        <div class="Contexte">
            <div id="1.1">
                <h3>1.1) Les outils utilisés</h3>
                    <a class="resultat" href="https://www.pearltrees.com">- pearltrees<br></a>
                    <a class="resultat" href="https://www.google.fr/alerts">- google alerts<br></a>
                    <a class="resultat" href="https://feedly.com/">- feedly</a>
            </div>
            <div id="1.2">
                <a class="resultat" href="https://www.pearltrees.com/gabrielguery/artificial-general-inteligence/id87790323"><h3>1.2) Mon thème SLAM : Les AGI et leurs avancer.</h3></a>
            </div>
        </div>
    </main>
    <footer>
        <div id="projets">
            <h1 class="Titre">AUTRE VEILLE</h1>
            <div class="tout_carte">
                <div class="carte">
                    <a class="Projet" href="cyber.php">
                        <h1 class="Titre-Projet">Veille Cyber</h1>
                    </a>
                </div>
            </div>
        </div>
    </footer>
    </div>
    <script src="../../../main.js"></script>
</body>
</html>