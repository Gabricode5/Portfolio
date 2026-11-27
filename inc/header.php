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
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <title><?= e($pageTitle) ?></title>
</head>

<body class="light-theme<?= isset($bodyClass) ? ' ' . e($bodyClass) : '' ?>">
    <script>
        /* Applique le thème avant le premier rendu pour éviter un flash clair. */
        (function () {
            var t = null;
            try { t = localStorage.getItem('theme'); } catch (e) {}
            if (!t) t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            if (t === 'dark') document.body.classList.replace('light-theme', 'dark-theme');
        })();
    </script>
    <canvas id="particles-canvas" aria-hidden="true"></canvas>
    <div class="hero-orb hero-orb-1" aria-hidden="true"></div>
    <div class="hero-orb hero-orb-2" aria-hidden="true"></div>
    <header>
        <div class="logo"><a href="<?= $base ?>index.php"><?= SITE_AUTEUR ?></a></div>
        <nav class="main-nav" id="main-nav">
            <a href="<?= $lienAccueil ?>#parcours">Parcours</a>
            <a href="<?= $lienAccueil ?>#projets">Projets</a>
            <a href="<?= $lienAccueil ?>#competences">Compétences</a>
            <a href="<?= $lienAccueil ?>#certifications">Certifications</a>
            <a href="<?= $lienAccueil ?>#veilles">Veilles</a>
        </nav>
        <div class="header-actions">
            <?php include __DIR__ . '/theme-toggle.php'; ?>
            <button class="mobile-menu-toggle" type="button" aria-label="Menu" aria-controls="main-nav" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </header>
