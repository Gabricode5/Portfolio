<?php
$base = '../../';
require __DIR__ . '/../../lib/common.php';
$currentSlug = 'detection-posture-ia';
$pageTitle = 'BOB, analyse de posture par IA | ' . SITE_AUTEUR;
$pageDescription = "BOB : détection du squelette, calcul des angles articulaires en 3D et analyse de posture par un LLM qui tourne entièrement en local.";
include __DIR__ . '/../../inc/header.php';
?>

    <main class="project-page">

        <div class="project-hero">
            <a class="project-breadcrumb" href="../../index.php#projets">← Projets</a>
            <h1 class="project-hero-title">BOB — Analyse de posture par IA locale</h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Projet école</span>
                <span class="project-tag project-tag-date">Févr. – juil. 2026 · Bachelor Développeur IA, ECE Rennes</span>
            </div>
            <p class="project-lead">Détecter le squelette du corps, mesurer les angles des articulations, puis les faire commenter par une IA qui tourne entièrement en local.</p>
            <div class="project-links">
                <a class="btn btn-primary" href="https://github.com/Gabricode5/computer_vision" target="_blank" rel="noopener">Code source</a>
            </div>
            <ul class="project-stack" aria-label="Technologies">
                <li class="skill-badge">Python</li>
                <li class="skill-badge">MediaPipe</li>
                <li class="skill-badge">OpenCV</li>
                <li class="skill-badge">Ollama</li>
                <li class="skill-badge">llama3.2</li>
                <li class="skill-badge">FastAPI</li>
                <li class="skill-badge">Streamlit</li>
                <li class="skill-badge">NumPy</li>
                <li class="skill-badge">Docker</li>
            </ul>
        </div>

        <section class="project-showcase" aria-label="Aperçu">
            <figure class="project-figure">
                <a href="img/squelettes-33-points.webp" target="_blank" class="skeleton"><img src="img/squelettes-33-points.webp" alt="Squelettes détectés : squat, arraché, sprint" class="project-image showcase-image" width="1698" height="640"></a>
                <figcaption>Squelettes détectés par le projet (squat, arraché, sprint) : seuls les points sont affichés, pas les photos.</figcaption>
            </figure>
        </section>

        <div class="project-sections">

            <section class="project-section">
                <h2 class="block-title"><span class="block-number">01</span> Le problème</h2>
                <div class="block-content">
                    <p>Une mauvaise posture pendant un exercice (squat, soulevé, course) peut entraîner des blessures. Sans coach, il est difficile de savoir si son genou ou son dos est bien placé.</p>
                    <p>Ce projet d'école servait à démontrer l'intégration de services d'IA. Je l'ai présenté lors de mon <strong>oral final de Bachelor</strong> (épreuve E2).</p>
                    <p>Mon objectif : détecter la posture, la traduire en mesures exploitables, puis la faire analyser par « BOB », un LLM local. Aucune image n'est envoyée à un service externe.</p>
                </div>
            </section>

            <section class="project-section">
                <h2 class="block-title"><span class="block-number">02</span> Ce que j'ai construit</h2>
                <div class="block-content">
                    <ul>
                        <li><strong>Détection de pose</strong> : 33 points clés du corps avec MediaPipe Pose, sur une image ou en direct depuis la webcam.</li>
                        <li><strong>Angles articulaires 3D</strong> : coudes, hanches, genoux et inclinaison du tronc, calculés à partir des coordonnées x, y, z.</li>
                        <li><strong>Analyse par LLM local</strong> : BOB (llama3.2:3b via Ollama) reçoit les points et les angles, puis rédige une analyse et des recommandations.</li>
                        <li><strong>Chat interactif</strong> : l'utilisateur pose ses questions sur la dernière posture détectée.</li>
                        <li><strong>API conteneurisée</strong> : backend FastAPI (<code>POST /analyze</code>) livré avec un Dockerfile.</li>
                    </ul>
                </div>

                <h3 class="block-heading">Architecture et mesures</h3>
                <div class="project-gallery">
                    <figure class="project-figure">
                        <a href="img/schema-architecture.webp" target="_blank" class="skeleton"><img src="img/schema-architecture.webp" alt="Architecture : Streamlit, FastAPI, Ollama" class="project-image" loading="lazy" width="1526" height="472"></a>
                        <figcaption>Architecture : tout tourne en local.</figcaption>
                    </figure>
                    <figure class="project-figure">
                        <a href="img/angles-articulaires.webp" target="_blank" class="skeleton"><img src="img/angles-articulaires.webp" alt="Angles articulaires transmis à BOB" class="project-image" loading="lazy" width="1092" height="700"></a>
                        <figcaption>Angles articulaires calculés et transmis à BOB.</figcaption>
                    </figure>
                </div>
            </section>

            <section class="project-section">
                <h2 class="block-title"><span class="block-number">03</span> Ce que j'en retiens</h2>
                <div class="block-content">
                    <p>Ce projet m'a fait découvrir la vision par ordinateur appliquée au corps humain. J'ai compris qu'un LLM ne sait pas « voir » une liste de coordonnées : il faut lui donner des mesures qu'il peut interpréter, comme des angles. C'est pour cela que j'ai ajouté le calcul des angles en 3D. La migration vers la nouvelle API de MediaPipe m'a aussi appris à garder un code compatible pendant une mise à jour.</p>
                </div>
                <div class="competences-grid is-grid">
                    <div class="competence-card">
                        <div class="comp-title">Vision par ordinateur</div>
                        <p>Utiliser un modèle de détection de pose et exploiter ses sorties.</p>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Géométrie appliquée</div>
                        <p>Calculer des angles 3D avec le produit scalaire.</p>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Prompt engineering</div>
                        <p>Structurer les données pour obtenir une analyse utile d'un petit modèle local.</p>
                    </div>
                    <div class="competence-card">
                        <div class="comp-code">C6</div>
                        <div class="comp-title">Veille technique</div>
                        <p>Suivi des évolutions de MediaPipe et migration de la version 0.10.15 vers 0.10.35 (nouvelle API Tasks).</p>
                    </div>
                    <div class="competence-card">
                        <div class="comp-code">C7</div>
                        <div class="comp-title">Identification de services d'IA</div>
                        <p>Choix de MediaPipe Pose pour la détection et d'un LLM local pour l'analyse, sans cloud et avec ses limites de qualité.</p>
                    </div>
                    <div class="competence-card">
                        <div class="comp-code">C8</div>
                        <div class="comp-title">Paramétrage d'un service d'IA</div>
                        <p>Pose Landmarker en mode image et vidéo (seuils de confiance, une seule personne) ; appel d'Ollama depuis FastAPI avec prompt structuré, gestion des erreurs et du timeout.</p>
                    </div>
                </div>
            </section>

        </div>

<?php include __DIR__ . '/../../inc/related-projects.php'; ?>

    </main>

<?php include __DIR__ . '/../../inc/footer.php'; ?>
