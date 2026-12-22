<?php
$estAccueil = ($base === '');
$lienAccueil = $estAccueil ? '' : $base . 'index.php';
$description = $pageDescription ?? SITE_DESCRIPTION;
$cheminPage = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$urlPage = SITE_URL . preg_replace('#/index\.php$#', '/', $cheminPage);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= fichierVersionne($base, 'style.css') ?>">
    <!-- Favicon : suit le thème du site (script plus bas et main.js) ; prefers-color-scheme sert de repli sans JS -->
    <link rel="icon" type="image/svg+xml" id="favicon" href="<?= $base ?>favicon.svg" data-clair="<?= $base ?>favicon.svg" data-sombre="<?= $base ?>favicon-sombre.svg" media="(prefers-color-scheme: light), (prefers-color-scheme: no-preference)">
    <link rel="icon" type="image/svg+xml" id="favicon-repli" href="<?= $base ?>favicon-sombre.svg" media="(prefers-color-scheme: dark)">
    <link rel="apple-touch-icon" href="<?= $base ?>apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($description) ?>">
    <link rel="canonical" href="<?= e($urlPage) ?>">
    <!-- Aperçu de partage (LinkedIn, Facebook, X, messageries) -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:site_name" content="<?= SITE_AUTEUR ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:url" content="<?= e($urlPage) ?>">
    <meta property="og:image" content="<?= SITE_URL ?>/assets/apercu-partage.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Gabriel Guery, élève ingénieur en intelligence artificielle à l'ECE Paris">
    <meta name="twitter:card" content="summary_large_image">
</head>

<body class="light-theme<?= isset($bodyClass) ? ' ' . e($bodyClass) : '' ?>">
    <script>
        /* Applique le thème avant le premier rendu pour éviter un flash clair. */
        (function () {
            var t = null;
            try { t = localStorage.getItem('theme'); } catch (e) {}
            if (!t) t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            if (t === 'dark') document.body.classList.replace('light-theme', 'dark-theme');
            var f = document.getElementById('favicon');
            var r = document.getElementById('favicon-repli');
            if (r) r.remove();
            if (f) { f.removeAttribute('media'); f.href = t === 'dark' ? f.dataset.sombre : f.dataset.clair; }
        })();
    </script>
    <script>
        /* Squelettes : chaque .skeleton couvre son image (ou l'affiche de sa vidéo) puis s'efface une fois celle-ci chargée.
           Placé avant le contenu pour ne manquer aucun événement « load » ; sans JS, aucun squelette n'est affiché. */
        (function () {
            document.documentElement.classList.add('js');

            function passerLaMain(media, src) {
                var cadre = media.closest('.skeleton');
                if (!cadre || cadre.classList.contains('is-ready')) return;
                // Image déjà en cache ou presque instantanée : pas de fondu, sinon le squelette clignote.
                var mesure = performance.getEntriesByName(src).pop();
                if (!mesure || mesure.duration < 100) cadre.classList.add('is-instant');
                cadre.classList.add('is-ready');
            }

            // « load » et « error » ne remontent pas : on les écoute en phase de capture.
            ['load', 'error'].forEach(function (type) {
                document.addEventListener(type, function (e) {
                    if (e.target.tagName === 'IMG') passerLaMain(e.target, e.target.currentSrc);
                }, true);
            });

            // Une vidéo ne signale pas le chargement de son affiche : on la suit avec une image.
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('.skeleton > video[poster]').forEach(function (video) {
                    var affiche = new Image();
                    var pret = function () { passerLaMain(video, video.poster); };
                    affiche.onload = affiche.onerror = pret;
                    video.addEventListener('play', pret);
                    affiche.src = video.poster;
                });
            });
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
        </nav>
        <div class="header-actions">
            <?php include __DIR__ . '/theme-toggle.php'; ?>
            <button class="mobile-menu-toggle" type="button" aria-label="Menu" aria-controls="main-nav" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </header>
