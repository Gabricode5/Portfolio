<?php
$base = '../../';
require __DIR__ . '/../../lib/common.php';
$currentSlug = 'embedding-lab';
$pageTitle = 'Embedding Lab | ' . SITE_AUTEUR;
include __DIR__ . '/../../inc/header.php';
?>

    <main class="project-page">

        <div class="project-hero reveal">
            <a class="project-breadcrumb" href="../../index.php#projets">← Projets</a>
            <h1 class="project-hero-title">Embedding Lab — De la mémoire sémantique à l'agent</h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Projet individuel</span>
                <span class="project-tag project-tag-date">Oct. – nov. 2026 · Piscine Lab IA, ECE Paris</span>
            </div>
            <p class="project-lead">Entraîner un modèle d'embeddings capable de distinguer une décision validée d'une décision remplacée, pour la piscine d'entrée au Lab IA de mon école.</p>
        </div>

        <div class="project-layout">

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">01</span> Contexte &amp; objectifs</h2>
                <div class="block-content">
                    <p>Projet réalisé seul en un mois (16 octobre – 16 novembre 2026) pour la <strong>piscine Intelligence Lab</strong> de l'ECE, sur le sujet « De la mémoire sémantique à l'agent intelligent ».</p>
                    <p>Dans un projet, les informations sont dispersées entre plusieurs réunions. Une recherche vectorielle classique rapproche les phrases qui parlent du même sujet, mais elle ne fait pas la différence entre un budget <em>proposé</em>, <em>validé</em> ou <em>remplacé</em>.</p>
                    <p>La question posée : peut-on entraîner des embeddings qui aident un agent à savoir ce qui a été décidé, qui en est responsable et ce qui est encore valable ?</p>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">02</span> Ce que j'ai construit</h2>
                <div class="block-content">
                    <ul>
                        <li><strong>Encodeur fine-tuné</strong> : e5-base adapté par apprentissage contrastif, avec des exemples négatifs difficiles.</li>
                        <li><strong>Mémoire des décisions</strong> : un cross-encodeur mDeBERTa prédit quelle décision en remplace une autre, pour que la version en vigueur passe devant l'ancienne.</li>
                        <li><strong>Évaluation rigoureuse</strong> : réglages sur train et validation, mesure unique sur deux jeux de test, comparaison avec BM25 et bge-m3, essai sur de vraies réunions (QMSum).</li>
                        <li><strong>Agent de démonstration</strong> : il répond en citant ses sources, prépare des dossiers et des brouillons d'action qu'il n'exécute jamais, et sait dire quand l'information n'existe pas.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">03</span> Architecture</h2>
                <div class="project-gallery">
                    <figure class="project-figure">
                        <a href="img/schema-architecture.webp" target="_blank"><img src="img/schema-architecture.webp" alt="Architecture : requête, analyse de l'intention, recherche dense, vérification, choix de l'opération" class="project-image" loading="lazy"></a>
                        <figcaption>Le modèle de langage n'intervient qu'en fin de chaîne, pour rédiger à partir des unités retenues.</figcaption>
                    </figure>
                    <figure class="project-figure">
                        <a href="img/schema-bi-encodeur-cross-encodeur.webp" target="_blank"><img src="img/schema-bi-encodeur-cross-encodeur.webp" alt="Bi-encodeur et cross-encodeur" class="project-image" loading="lazy"></a>
                        <figcaption>Bi-encodeur pour la recherche, cross-encodeur pour les relations entre décisions.</figcaption>
                    </figure>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">04</span> Résultats</h2>
                <div class="key-figures">
                    <div class="key-figure"><span class="key-figure-value">0,72 → 0,88</span><span class="key-figure-label">MRR@10 : modèle d'origine contre système complet</span></div>
                    <div class="key-figure"><span class="key-figure-value">24 / 25</span><span class="key-figure-label">demandes réussies par l'agent, aucun mail mal adressé</span></div>
                    <div class="key-figure"><span class="key-figure-value">7 ms</span><span class="key-figure-label">par recherche avec mémoire (≈ 6 s avec la rédaction LLM)</span></div>
                    <div class="key-figure"><span class="key-figure-value">191</span><span class="key-figure-label">questions sur 14 projets fictifs et 270 unités de réunion</span></div>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">05</span> Démonstration</h2>
                <video class="project-video" controls preload="none" poster="img/video-demonstration-apercu.jpg">
                    <source src="img/video-demonstration.mp4" type="video/mp4">
                    Votre navigateur ne lit pas les vidéos. <a href="img/video-demonstration.mp4">Télécharger la vidéo</a>.
                </video>
                <div class="project-gallery" style="margin-top: 1.6rem;">
                    <figure class="project-figure">
                        <a class="browser-frame" href="img/interface-comparaison.webp" target="_blank">
                                <div class="browser-bar"><i></i><i></i><i></i><span class="browser-url">localhost:8501 · Agent de réunions</span></div>
                                <img src="img/interface-comparaison.webp" alt="Comparaison entre le modèle non entraîné et le système complet" loading="lazy">
                            </a>
                        <figcaption>Même question : le modèle d'origine cite un budget proposé, le système complet trouve le budget validé.</figcaption>
                    </figure>
                    <div class="gallery-duo">
                        <figure class="project-figure">
                            <a class="browser-frame" href="img/interface-abstention.webp" target="_blank">
                                <div class="browser-bar"><i></i><i></i><i></i><span class="browser-url">localhost:8501 · Agent de réunions</span></div>
                                <img src="img/interface-abstention.webp" alt="L'agent s'abstient quand l'information n'existe pas" loading="lazy">
                            </a>
                            <figcaption>Abstention : l'agent dit quand l'information n'existe pas et refuse d'agir sur une hypothèse.</figcaption>
                        </figure>
                        <figure class="project-figure">
                            <a class="browser-frame" href="img/interface-dossier.webp" target="_blank">
                                <div class="browser-bar"><i></i><i></i><i></i><span class="browser-url">localhost:8501 · Agent de réunions</span></div>
                                <img src="img/interface-dossier.webp" alt="Dossier de projet généré" loading="lazy">
                            </a>
                            <figcaption>Dossier de projet généré : chaque élément cite sa réunion d'origine.</figcaption>
                        </figure>
                    </div>
                </div>
                <div class="doc-grid" style="margin-top: 1.2rem;">
                    <a class="doc-card" href="https://github.com/Gabricode5/EMBEDDING-LAB" target="_blank" rel="noopener">
                        <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        Code source GitHub
                    </a>
                    <a class="doc-card" href="https://github.com/Gabricode5/EMBEDDING-LAB/blob/main/docs/RAPPORT.pdf" target="_blank" rel="noopener">
                        <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        Rapport final (24 pages)
                    </a>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">06</span> Technologies utilisées</h2>
                <div class="skill-badges" style="justify-content: flex-start;">
                    <span class="skill-badge">Python</span>
                    <span class="skill-badge">PyTorch</span>
                    <span class="skill-badge">Sentence-Transformers</span>
                    <span class="skill-badge">Hugging Face</span>
                    <span class="skill-badge">e5-base</span>
                    <span class="skill-badge">mDeBERTa</span>
                    <span class="skill-badge">Ollama</span>
                    <span class="skill-badge">Streamlit</span>
                    <span class="skill-badge">scikit-learn</span>
                    <span class="skill-badge">pytest</span>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">07</span> Ressenti personnel</h2>
                <div class="block-content">
                    <p>Ce projet m'a appris qu'un bon modèle ne suffit pas : il faut surtout une évaluation honnête. J'ai réglé sur train et validation, puis mesuré le test une seule fois, même quand la validation se trompait. J'ai aussi vu qu'une mauvaise donnée coûte plus cher qu'une absence de donnée : une fausse relation fait disparaître une décision valide. Le plus formateur a été de comprendre pourquoi un entraînement n'apprenait rien, jusqu'à trouver un problème de précision fp16 avec DeBERTa.</p>
                    <ul>
                        <li><strong>Rigueur expérimentale</strong> : plusieurs graines, jeux de test séparés, résultats négatifs gardés et expliqués.</li>
                        <li><strong>Débogage</strong> : diagnostiquer un entraînement qui diverge et une régression introduite par un commit.</li>
                        <li><strong>IA responsable</strong> : un agent qui s'abstient, cite ses sources et n'exécute jamais d'action seul.</li>
                        <li><strong>Esprit critique</strong> : mesurer le coût réel d'une brique avant de l'intégrer.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">08</span> Compétences mobilisées</h2>
                <div class="competences-grid">
                    <div class="competence-card">
                        <div class="comp-title">Entraîner et adapter un modèle d'IA</div>
                        <ul><li>Fine-tuning contrastif d'e5-base, cross-encodeur mDeBERTa pour les relations.</li></ul>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Évaluer un système d'IA</div>
                        <ul><li>MRR@10, Recall@k, nDCG, précision et rappel, protocole train / validation / test.</li></ul>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Constituer un jeu de données</div>
                        <ul><li>Réunions fictives générées par LLM, validation par schéma, relecture et détection d'erreurs.</li></ul>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Livrer une démonstration reproductible</div>
                        <ul><li>Interface Streamlit, script qui recrée les modèles, tests pytest sans GPU.</li></ul>
                    </div>
                </div>
            </section>

        </div>

<?php include __DIR__ . '/../../inc/related-projects.php'; ?>

    </main>

<?php include __DIR__ . '/../../inc/footer.php'; ?>
