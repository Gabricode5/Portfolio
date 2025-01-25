<?php include '../../../lib/common.php'; ?>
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
    <title>Veille Cyber</title>
</head>

<body>
    <header>
            <div class="Logo"><a href="../../../index.html"><img src="../../img/logo.png"></a></div>
            <div class="Groupe-titre">
                <div class="NOM-projet">Veille cyber</div>
                <div class="droit">
                    <div class="Raison">Personnel</div>
                    <div class="Date">1ère année BTS</div>
                </div>
            </div>
            <?php include '../../../inc/barre.php'; ?>
    </header>
    <div class="mainfoot">
    <main>
        <div class="DET_STA">
            <div class="Details">
                <div class="Titre">Veille Cyber</div>
                <a class="resultat" href="#1.1">1.1) Les outils utilisés<br></a>
                <a class="resultat" href="#1.2">1.2) Les thèmes suivis<br></a>
            </div>
        </div>
        <div class="Contexte">
            <div id="1.1">
                <h3>1.1) Les outils utilisés</h3>
                    <a class="resultat" href="https://www.pearltrees.com">- pearltrees<br></a>
                    <a class="resultat" href="https://www.google.fr/alerts">- google alerts<br></a>
                    <a class="resultat" href="https://feedly.com/">- feedly</a>
            </div>
            <div id="1.2">
                <a class="resultat" href="https://www.pearltrees.com/gabrielguery/ia-dans-le-code/id76520510"><h3>1.2) Les thèmes suivis</h3></a>
            </div>
        </div>
    </main>
    <footer>
        <div id="projets">
            <h1 class="Titre">AUTRE VEILLE</h1>
            <div class="tout_carte">
                <div class="carte">
                    <a class="Projet" href="../Cyber/cyber.php">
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