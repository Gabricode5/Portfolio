<?php
$base = '../../';
require __DIR__ . '/../../lib/common.php';
$currentSlug = 'classificateur-images';
$pageTitle = "Classificateur d'images IA | " . SITE_AUTEUR;
include __DIR__ . '/../../inc/header.php';
?>

    <main class="project-page">

        <div class="project-hero reveal">
            <a class="project-breadcrumb" href="../../index.php#projets">← Projets</a>
            <h1 class="project-hero-title">Classificateur d'images IA</h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Projet personnel</span>
                <span class="project-tag project-tag-date">2025</span>
            </div>
        </div>

        <div class="project-layout">

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">01</span> Contexte & Objectifs</h2>
                <div class="block-content">
                    <p>Application Python de classification d'images par intelligence artificielle, conçue pour démontrer des compétences en IA, développement Python et création d'interfaces utilisateur via <strong>Gradio</strong>.</p>
                    <p>Le projet exploite un modèle de vision par ordinateur préentraîné (<strong>ResNet50</strong>) via TensorFlow, accessible depuis une interface web intuitive.</p>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">02</span> Fonctionnalités</h2>
                <div class="block-content">
                    <ul>
                        <li>Chargement d'images locales ou en ligne par l'utilisateur.</li>
                        <li>Affichage de la classe prédite avec le <strong>score de confiance</strong>.</li>
                        <li>Affichage des <strong>5 classes les plus probables</strong> avec leur pourcentage.</li>
                        <li>Interface web avec glisser-déposer ou bouton d'upload.</li>
                        <li>Sauvegarde des prédictions dans un fichier <code>.csv</code>.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">03</span> Technologies utilisées</h2>
                <div class="skill-badges" style="justify-content: flex-start;">
                    <span class="skill-badge">Python 3.10+</span>
                    <span class="skill-badge">TensorFlow</span>
                    <span class="skill-badge">ResNet50</span>
                    <span class="skill-badge">Gradio</span>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">04</span> Interface & Démonstration</h2>
                <a class="browser-frame" href="img/interface-gradio.png" target="_blank" style="max-width: 760px; margin: 0 auto;">
                    <div class="browser-bar"><i></i><i></i><i></i><span class="browser-url">gabricode-image-organisation.hf.space</span></div>
                    <img src="img/interface-gradio.png" alt="Interface Gradio du classificateur d'images" loading="lazy">
                </a>
                <div class="doc-grid" style="margin-top: 1.2rem;">
                    <a class="doc-card" href="https://gabricode-image-organisation.hf.space/" target="_blank" rel="noopener">
                        <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        Démo Hugging Face
                    </a>
                    <a class="doc-card" href="https://github.com/Gabricode5/IMAGE_ORGANISATION" target="_blank" rel="noopener">
                        <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        Code source GitHub
                    </a>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">05</span> Ressenti Personnel</h2>
                <div class="block-content">
                    <p>Ce projet m'a permis de renforcer mes compétences pratiques en IA, notamment dans l'exploitation de modèles de <strong>vision par ordinateur</strong> et la construction d'une interface utilisateur complète avec Gradio.</p>
                    <p>Il m'a également sensibilisé aux problématiques de <strong>déploiement d'applications IA</strong> sur le web.</p>
                </div>
            </section>

        </div>

<?php include __DIR__ . '/../../inc/related-projects.php'; ?>

    </main>

<?php include __DIR__ . '/../../inc/footer.php'; ?>
