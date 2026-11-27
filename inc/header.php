<?php
$estAccueil = ($base === '');
$lienAccueil = $estAccueil ? '' : $base . 'index.php';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= $base ?>style.css">
    <link rel="icon" type="image/svg+xml" href="<?= $base ?>favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300..700&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
    <title><?= e($pageTitle) ?></title>
</head>

<body class="light-theme<?= isset($bodyClass) ? ' ' . e($bodyClass) : '' ?>">
    <canvas id="particles-canvas"></canvas>
    <div id="scroll-progress"></div>
    <header>
        <div class="logo"><a href="<?= $base ?>index.php">G</a></div>
        <nav class="main-nav">
            <a href="<?= $lienAccueil ?>#parcours">Parcours</a>
            <a href="<?= $lienAccueil ?>#projets">Projets</a>
            <a href="<?= $lienAccueil ?>#competences">Compétences</a>
            <a href="<?= $lienAccueil ?>#certifications">Certifications</a>
            <a href="<?= $lienAccueil ?>#veilles">Veilles</a>
        </nav>
        <?php include __DIR__ . '/theme-toggle.php'; ?>
    </header>
