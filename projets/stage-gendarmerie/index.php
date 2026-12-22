<?php
$base = '../../';
require __DIR__ . '/../../lib/common.php';
$currentSlug = 'stage-gendarmerie';
$pageTitle = "Stage Gendarmerie de la Sarthe | " . SITE_AUTEUR;
$pageDescription = "Stage à la Gendarmerie de la Sarthe : application web et base de données pour gérer plus de 670 cartes SIM, en remplacement d'un fichier Excel.";
include __DIR__ . '/../../inc/header.php';
$iconeLien = '<svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>';
?>

    <main class="project-page">

        <div class="project-hero">
            <a class="project-breadcrumb" href="../../index.php#projets">← Projets</a>
            <h1 class="project-hero-title">Gendarmerie de la Sarthe — SOLC</h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Stage</span>
                <span class="project-tag project-tag-date">21 mai – 21 juin 2024 · 1re année BTS SIO</span>
            </div>
            <p class="project-lead">Une application web avec base de données pour gérer les plus de 670 cartes SIM du groupement, en remplacement d'un fichier Excel.</p>
            <ul class="project-stack" aria-label="Technologies">
                <li class="skill-badge">PHP</li>
                <li class="skill-badge">HTML</li>
                <li class="skill-badge">CSS</li>
                <li class="skill-badge">MySQL</li>
                <li class="skill-badge">SQL</li>
                <li class="skill-badge">Figma</li>
                <li class="skill-badge">Draw.io</li>
                <li class="skill-badge">Excel</li>
            </ul>
        </div>

        <section class="project-showcase is-narrow" aria-label="Base de données">
            <figure class="project-figure">
                <a href="img/schema-bdd.png" target="_blank" class="skeleton"><img src="img/schema-bdd.png" alt="Schéma de la base de données de gestion des cartes SIM" class="project-image" width="1040" height="762"></a>
                <figcaption>Schéma de la base de données conçue pour remplacer le fichier Excel.</figcaption>
            </figure>
        </section>

        <div class="project-sections">

            <section class="project-section">
                <h2 class="block-title"><span class="block-number">01</span> Le problème</h2>
                <div class="block-content">
                    <p>Stage effectué au sein du <strong>Groupement de la Gendarmerie Départementale de la Sarthe</strong>, dans la Section Opérationnelle de Lutte Contre les Cybermenaces (SOLC). J'étais intégré à l'équipe <strong>SIC</strong> (Systèmes d'Information et de Communication, 8 personnes), chargée de la maintenance des systèmes de communication, réseau, téléphonie, radio et informatique.</p>
                    <p>Les cartes SIM du groupement étaient suivies dans un fichier Excel, ce qui posait trois problèmes :</p>
                    <ul>
                        <li>une recherche inefficace (CTRL+F dans Excel) ;</li>
                        <li>des mises à jour difficiles ;</li>
                        <li>aucun accès simultané au fichier.</li>
                    </ul>
                </div>
            </section>

            <section class="project-section">
                <h2 class="block-title"><span class="block-number">02</span> Ce que j'ai construit</h2>
                <div class="block-content">
                    <p>Une <strong>application web</strong> en PHP avec une base MySQL, du cahier des charges à la maquette Figma, pour rechercher, mettre à jour et consulter les cartes SIM à plusieurs.</p>
                </div>
                <h3 class="block-heading">Documents</h3>
                <div class="doc-grid">
                    <a class="doc-card" href="https://drive.google.com/file/d/1zQu4xGPbSKwSJJgLMYT6faqPpZdiDB49/view" target="_blank" rel="noopener">
                        <?= $iconeLien ?>
                        Cahier des charges
                    </a>
                    <a class="doc-card" href="img/maquette-figma.pdf" target="_blank" rel="noopener">
                        <?= $iconeLien ?>
                        Maquette Figma
                    </a>
                    <a class="doc-card" href="img/schema-sii.png" target="_blank" rel="noopener">
                        <?= $iconeLien ?>
                        Schéma du SII
                    </a>
                </div>
            </section>

            <section class="project-section">
                <h2 class="block-title"><span class="block-number">03</span> Ce que j'en retiens</h2>
                <div class="block-content">
                    <p>Ce stage m'a fait découvrir un environnement professionnel structuré et les attentes d'une organisation publique.</p>
                    <ul>
                        <li><strong>Gestion des données</strong> : concevoir un outil à partir des besoins réels des utilisateurs.</li>
                        <li><strong>Bases de données</strong> : modéliser et créer une base relationnelle.</li>
                        <li><strong>Autonomie</strong> : avancer seul sur un développement, du besoin à la base de données.</li>
                        <li><strong>Sécurité des données</strong> : travailler dans un contexte sensible.</li>
                    </ul>
                </div>
                <h3 class="block-heading">Compétences du référentiel BTS SIO</h3>
                <div class="competences-grid is-grid">
                    <a class="competence-card" href="https://docs.google.com/document/d/13ugIv0F8mu3yBNxSSeg6PUOCi1nxMDK5ZvJM_kumiB0/edit" target="_blank" rel="noopener">
                        <div class="comp-code">B1.2.3</div>
                        <div class="comp-title">Collecter, suivre et orienter des demandes</div>
                    </a>
                    <a class="competence-card" href="https://docs.google.com/document/d/1QZnf6i0D85NBdS_WcYYjgQ9IUJmnt4_8D3trF5kMj_c/edit" target="_blank" rel="noopener">
                        <div class="comp-code">B1.4.1</div>
                        <div class="comp-title">Analyser les objectifs et les modalités d'organisation d'un projet</div>
                    </a>
                </div>
            </section>

        </div>

<?php include __DIR__ . '/../../inc/related-projects.php'; ?>

    </main>

<?php include __DIR__ . '/../../inc/footer.php'; ?>
