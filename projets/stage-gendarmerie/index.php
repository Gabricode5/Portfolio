<?php
$base = '../../';
require __DIR__ . '/../../lib/common.php';
$currentSlug = 'stage-gendarmerie';
$pageTitle = "Stage Gendarmerie de la Sarthe | " . SITE_AUTEUR;
include __DIR__ . '/../../inc/header.php';
?>

    <main class="project-page">

        <div class="project-hero reveal">
            <a class="project-breadcrumb" href="../../index.php#projets">← Projets</a>
            <h1 class="project-hero-title">Gendarmerie de la Sarthe — SOLC</h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Stage</span>
                <span class="project-tag project-tag-date">21 mai – 21 juin 2024 · 1ère année BTS SIO</span>
            </div>
        </div>

        <div class="project-layout">

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">01</span> Présentation</h2>
                <div class="block-content">
                    <p>Stage effectué au sein du <strong>Groupement de la Gendarmerie Départementale de la Sarthe</strong>, dans la Section Opérationnelle de Lutte Contre les Cybermenaces (SOLC).</p>
                    <p>Intégré à l'équipe <strong>SIC</strong> (Systèmes d'Information et de Communication, 8 personnes), chargée de la maintenance des systèmes de communication, réseau, téléphonie, radio et informatique.</p>
                    <div class="doc-grid" style="margin-top: 1.2rem;">
                        <a class="doc-card" href="img/schema-sii.png" target="_blank" rel="noopener">
                            <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                            Schéma du SII
                        </a>
                    </div>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">02</span> Mission</h2>
                <div class="block-content">
                    <p>Création d'une <strong>application web</strong> avec base de données pour la gestion des cartes SIM du groupement (plus de 670 cartes), en remplacement d'un fichier Excel.</p>
                    <p>Problématiques à résoudre :</p>
                    <ul>
                        <li>Recherche inefficace (CTRL+F dans Excel)</li>
                        <li>Difficultés de mise à jour des données</li>
                        <li>Absence d'accès concurrent au fichier</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">03</span> Technologies utilisées</h2>
                <div class="skill-badges" style="justify-content: flex-start;">
                    <span class="skill-badge">PHP</span>
                    <span class="skill-badge">HTML</span>
                    <span class="skill-badge">CSS</span>
                    <span class="skill-badge">MySQL</span>
                    <span class="skill-badge">SQL</span>
                    <span class="skill-badge">Figma</span>
                    <span class="skill-badge">Draw.io</span>
                    <span class="skill-badge">Excel</span>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">04</span> Réalisations</h2>
                <div class="doc-grid">
                    <a class="doc-card" href="https://drive.google.com/file/d/1zQu4xGPbSKwSJJgLMYT6faqPpZdiDB49/view" target="_blank" rel="noopener">
                        <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        Cahier des charges
                    </a>
                    <a class="doc-card" href="img/schema-bdd.png" target="_blank" rel="noopener">
                        <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        Schéma base de données
                    </a>
                    <a class="doc-card" href="img/maquette-figma.pdf" target="_blank" rel="noopener">
                        <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        Maquette Figma
                    </a>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">05</span> Ressenti Personnel</h2>
                <div class="block-content">
                    <p>Ce stage m'a permis de découvrir un environnement professionnel structuré et de mieux comprendre les attentes d'une organisation publique.</p>
                    <ul>
                        <li>Meilleure compréhension de la <strong>gestion des données</strong> et des outils répondant aux besoins utilisateurs.</li>
                        <li>Développement des compétences en <strong>création de bases de données</strong>.</li>
                        <li>Expérience concrète de <strong>travail en autonomie</strong>.</li>
                        <li>Prise de conscience de l'importance de la <strong>sécurité des données</strong> dans un contexte sensible.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">06</span> Compétences validées</h2>
                <div class="competences-grid">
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
