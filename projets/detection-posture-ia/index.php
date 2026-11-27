<?php
$base = '../../';
require __DIR__ . '/../../lib/common.php';
$currentSlug = 'detection-posture-ia';
$pageTitle = 'BOB, analyse de posture par IA | ' . SITE_AUTEUR;
include __DIR__ . '/../../inc/header.php';
?>

    <main class="project-page">

        <div class="project-hero reveal">
            <a class="project-breadcrumb" href="../../index.php#projets">← Projets</a>
            <h1 class="project-hero-title">BOB — Analyse de posture par IA locale</h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Projet école</span>
                <span class="project-tag project-tag-date">Févr. – juil. 2026 · Bachelor Développeur IA, ECE Rennes</span>
            </div>
            <p class="project-lead">Détecter le squelette du corps, mesurer les angles des articulations, puis les faire commenter par une IA qui tourne entièrement en local.</p>
        </div>

        <div class="project-layout">

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">01</span> Contexte &amp; objectifs</h2>
                <div class="block-content">
                    <p>Une mauvaise posture pendant un exercice (squat, soulevé, course) peut entraîner des blessures. Sans coach, il est difficile de savoir si son genou ou son dos est bien placé.</p>
                    <p>Ce projet d'école servait à démontrer l'intégration de services d'IA. Je l'ai présenté lors de mon <strong>oral final de Bachelor</strong> (épreuve E2).</p>
                    <p>Mon objectif : détecter la posture, la traduire en mesures exploitables, puis la faire analyser par « BOB », un LLM local. Aucune image n'est envoyée à un service externe.</p>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">02</span> Fonctionnalités</h2>
                <div class="block-content">
                    <ul>
                        <li><strong>Détection de pose</strong> : 33 points clés du corps avec MediaPipe Pose, sur une image ou en direct depuis la webcam.</li>
                        <li><strong>Angles articulaires 3D</strong> : coudes, hanches, genoux et inclinaison du tronc, calculés à partir des coordonnées x, y, z.</li>
                        <li><strong>Analyse par LLM local</strong> : BOB (llama3.2:3b via Ollama) reçoit les points et les angles, puis rédige une analyse et des recommandations.</li>
                        <li><strong>Chat interactif</strong> : l'utilisateur pose ses questions sur la dernière posture détectée.</li>
                        <li><strong>API conteneurisée</strong> : backend FastAPI (<code>POST /analyze</code>) livré avec un Dockerfile.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">03</span> Visuels</h2>
                <div class="project-gallery">
                    <figure class="project-figure">
                        <a href="img/squelettes-33-points.webp" target="_blank"><img src="img/squelettes-33-points.webp" alt="Squelettes détectés : squat, arraché, sprint" class="project-image" loading="lazy"></a>
                        <figcaption>Squelettes détectés par le projet (squat, arraché, sprint) : seuls les points sont affichés, pas les photos.</figcaption>
                    </figure>
                    <figure class="project-figure">
                        <a href="img/angles-articulaires.webp" target="_blank"><img src="img/angles-articulaires.webp" alt="Angles articulaires transmis à BOB" class="project-image" loading="lazy"></a>
                        <figcaption>Angles articulaires calculés et transmis à BOB.</figcaption>
                    </figure>
                    <figure class="project-figure">
                        <a href="img/schema-architecture.webp" target="_blank"><img src="img/schema-architecture.webp" alt="Architecture : Streamlit, FastAPI, Ollama" class="project-image" loading="lazy"></a>
                        <figcaption>Architecture : tout tourne en local.</figcaption>
                    </figure>
                </div>
                <div class="doc-grid" style="margin-top: 1.2rem;">
                    <a class="doc-card" href="https://github.com/Gabricode5/computer_vision" target="_blank" rel="noopener">
                        <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        Code source GitHub
                    </a>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">04</span> Technologies utilisées</h2>
                <div class="skill-badges" style="justify-content: flex-start;">
                    <span class="skill-badge">Python</span>
                    <span class="skill-badge">MediaPipe</span>
                    <span class="skill-badge">OpenCV</span>
                    <span class="skill-badge">Ollama</span>
                    <span class="skill-badge">llama3.2</span>
                    <span class="skill-badge">FastAPI</span>
                    <span class="skill-badge">Streamlit</span>
                    <span class="skill-badge">NumPy</span>
                    <span class="skill-badge">Docker</span>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">05</span> Ressenti personnel</h2>
                <div class="block-content">
                    <p>Ce projet m'a fait découvrir la vision par ordinateur appliquée au corps humain. J'ai compris qu'un LLM ne sait pas « voir » une liste de coordonnées : il faut lui donner des mesures qu'il peut interpréter, comme des angles. C'est pour cela que j'ai ajouté le calcul des angles en 3D. La migration vers la nouvelle API de MediaPipe m'a aussi appris à garder un code compatible pendant une mise à jour.</p>
                    <ul>
                        <li><strong>Vision par ordinateur</strong> : utiliser un modèle de détection de pose et exploiter ses sorties.</li>
                        <li><strong>Géométrie appliquée</strong> : calculer des angles 3D avec le produit scalaire.</li>
                        <li><strong>IA locale</strong> : faire tourner un LLM sans cloud, avec ses limites de qualité.</li>
                        <li><strong>Prompt engineering</strong> : structurer les données pour obtenir une analyse utile.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">06</span> Compétences mobilisées</h2>
                <div class="competences-grid">
                    <div class="competence-card">
                        <div class="comp-code">C6</div>
                        <div class="comp-title">Veille technique</div>
                        <ul><li>Suivi des évolutions de MediaPipe et migration de la version 0.10.15 vers 0.10.35 (nouvelle API Tasks).</li></ul>
                    </div>
                    <div class="competence-card">
                        <div class="comp-code">C7</div>
                        <div class="comp-title">Identification de services d'IA</div>
                        <ul><li>Choix de MediaPipe Pose pour la détection et d'un LLM local pour l'analyse, sans cloud.</li></ul>
                    </div>
                    <div class="competence-card">
                        <div class="comp-code">C8</div>
                        <div class="comp-title">Paramétrage d'un service d'IA</div>
                        <ul>
                            <li>MediaPipe Pose Landmarker paramétré en mode image et vidéo (seuils de confiance, une seule personne).</li>
                            <li>Appel d'Ollama depuis FastAPI, prompt structuré, gestion des erreurs et du timeout.</li>
                        </ul>
                    </div>
                </div>
            </section>

        </div>

<?php include __DIR__ . '/../../inc/related-projects.php'; ?>

    </main>

<?php include __DIR__ . '/../../inc/footer.php'; ?>
