<?php
$base = '../../';
require __DIR__ . '/../../lib/common.php';
$currentSlug = 'tiqia-support-ia';
$pageTitle = 'Tiqia, assistant de support IA | ' . SITE_AUTEUR;
include __DIR__ . '/../../inc/header.php';
?>

    <main class="project-page">

        <div class="project-hero reveal">
            <a class="project-breadcrumb" href="../../index.php#projets">← Projets</a>
            <h1 class="project-hero-title">Tiqia — Assistant de support client par IA</h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Chef de projet &amp; développeur</span>
                <span class="project-tag project-tag-date">2026 · Projet école puis personnel</span>
            </div>
            <p class="project-lead">Une IA qui répond aux clients uniquement à partir de la documentation de l'entreprise, et qui passe la main à un humain quand elle ne sait pas.</p>
        </div>

        <div class="project-layout">

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">01</span> Contexte &amp; objectifs</h2>
                <div class="block-content">
                    <img src="img/logo-tiqia.webp" alt="Logo Tiqia" class="project-logo">
                    <p>Les services clients reçoivent beaucoup de questions répétitives. La réponse existe souvent déjà dans la documentation (FAQ, guides, manuels), mais elle est difficile à retrouver, et les équipes support saturent.</p>
                    <p>Le projet est parti d'un cahier des charges de l'ECE Rennes : un « gestionnaire de tickets intelligent avec assistant virtuel », réalisé en groupe de trois pendant mon Bachelor. Je l'ai ensuite poursuivi seul pour en faire un outil installable chez un client.</p>
                    <p>Mon objectif : une IA qui ne répond qu'à partir de sources réelles. Quand elle ne sait pas, elle transfère la demande à un humain sans perdre le contexte. J'ai ensuite ajouté une passerelle pour la brancher sur <strong>GLPI</strong>, l'outil de helpdesk utilisé par de nombreuses DSI.</p>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">02</span> Fonctionnalités</h2>
                <div class="block-content">
                    <ul>
                        <li><strong>Chat IA sourcé (RAG)</strong> : l'IA cherche les passages pertinents dans la base de connaissances, puis rédige sa réponse en streaming.</li>
                        <li><strong>Escalade vers un humain</strong> : transfert à un agent SAV, création de ticket, notifications in-app et par email.</li>
                        <li><strong>Base de connaissances</strong> : import de PDF, DOCX, TXT et pages web, découpage, vectorisation et reclassement grâce aux retours 👍/👎.</li>
                        <li><strong>Passerelle GLPI</strong> : lecture des nouveaux tickets et suggestion de réponse en suivi privé, toujours validée par un technicien.</li>
                        <li><strong>Multi-fournisseurs IA</strong> : Mistral, Gemini, Claude, OpenAI ou Ollama en local.</li>
                        <li><strong>Sécurité et RGPD</strong> : authentification JWT, rôles, limitation de débit, protection contre l'injection de prompt, export et purge des données.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">03</span> Architecture</h2>
                <div class="archi-flow">
                    <div class="archi-step"><strong>Question</strong><span>interface Next.js</span></div>
                    <div class="archi-arrow" aria-hidden="true">→</div>
                    <div class="archi-step"><strong>Vectorisation</strong><span>embeddings Mistral</span></div>
                    <div class="archi-arrow" aria-hidden="true">→</div>
                    <div class="archi-step is-highlight"><strong>Recherche</strong><span>PostgreSQL + pgvector, puis reclassement</span></div>
                    <div class="archi-arrow" aria-hidden="true">→</div>
                    <div class="archi-step"><strong>Rédaction</strong><span>LLM, à partir des passages trouvés uniquement</span></div>
                    <div class="archi-arrow" aria-hidden="true">→</div>
                    <div class="archi-step"><strong>Réponse ou escalade</strong><span>vers un agent humain</span></div>
                </div>
                <p class="archi-caption">Parcours d'une question dans le chat (backend FastAPI).</p>
                <div class="archi-flow">
                    <div class="archi-step"><strong>Ticket GLPI</strong><span>nouveau ticket client</span></div>
                    <div class="archi-arrow" aria-hidden="true">→</div>
                    <div class="archi-step is-highlight"><strong>Passerelle</strong><span>bibliothèque rag_core, base dédiée</span></div>
                    <div class="archi-arrow" aria-hidden="true">→</div>
                    <div class="archi-step"><strong>Suggestion</strong><span>en suivi privé</span></div>
                    <div class="archi-arrow" aria-hidden="true">→</div>
                    <div class="archi-step"><strong>Validation</strong><span>par un technicien</span></div>
                </div>
                <p class="archi-caption">Passerelle GLPI : l'IA ne répond jamais seule au client final.</p>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">04</span> Technologies utilisées</h2>
                <div class="skill-badges" style="justify-content: flex-start;">
                    <span class="skill-badge">Python</span>
                    <span class="skill-badge">FastAPI</span>
                    <span class="skill-badge">Next.js</span>
                    <span class="skill-badge">TypeScript</span>
                    <span class="skill-badge">PostgreSQL</span>
                    <span class="skill-badge">pgvector</span>
                    <span class="skill-badge">Mistral AI</span>
                    <span class="skill-badge">SQLAlchemy</span>
                    <span class="skill-badge">Docker Compose</span>
                    <span class="skill-badge">Render</span>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">05</span> Démonstration</h2>
                <video class="project-video" controls preload="none" poster="img/video-presentation-apercu.jpg">
                    <source src="img/video-presentation.mp4" type="video/mp4">
                    Votre navigateur ne lit pas les vidéos. <a href="img/video-presentation.mp4">Télécharger la vidéo</a>.
                </video>
                <div class="doc-grid" style="margin-top: 1.2rem;">
                    <a class="doc-card" href="https://tiqia.fr" target="_blank" rel="noopener">
                        <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        Site Tiqia (tiqia.fr)
                    </a>
                    <a class="doc-card" href="https://github.com/Gabricode5/SmartTicket" target="_blank" rel="noopener">
                        <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        Code source GitHub
                    </a>
                    <a class="doc-card" href="img/cahier-des-charges.pdf" target="_blank">
                        <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        Cahier des charges
                    </a>
                    <a class="doc-card" href="img/schema-bdd-initial.png" target="_blank">
                        <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        Schéma BDD initial
                    </a>
                </div>
                <p class="archi-caption" style="margin: 1rem 0 0;">Le dépôt GitHub porte l'ancien nom du projet, SmartTicket.</p>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">06</span> Chiffres clés</h2>
                <div class="key-figures">
                    <div class="key-figure"><span class="key-figure-value">5</span><span class="key-figure-label">fournisseurs d'IA interchangeables (10 modèles)</span></div>
                    <div class="key-figure"><span class="key-figure-value">100 %</span><span class="key-figure-label">des suggestions GLPI validées par un humain</span></div>
                    <div class="key-figure"><span class="key-figure-value">~250 Mo</span><span class="key-figure-label">de RAM pour la passerelle GLPI complète</span></div>
                    <div class="key-figure"><span class="key-figure-value">324</span><span class="key-figure-label">commits et 26 fichiers de tests</span></div>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">07</span> Ressenti personnel</h2>
                <div class="block-content">
                    <p>Ce projet m'a fait passer d'un prototype d'école à un produit qu'on pourrait installer chez un client. J'ai appris qu'une IA utile en entreprise, c'est surtout tout ce qu'il y a autour du modèle : la qualité des données, la sécurité, la conformité et la place de l'humain. Le plus formateur a été de concevoir une IA qui ne répond jamais seule au client final dans GLPI.</p>
                    <ul>
                        <li><strong>Gestion de projet</strong> : piloter un groupe de trois, du cahier des charges à la soutenance.</li>
                        <li><strong>RAG</strong> : comprendre les vecteurs, la recherche par similarité et le reclassement.</li>
                        <li><strong>Sécurité</strong> : penser aux injections de prompt, aux secrets et au RGPD dès la conception.</li>
                        <li><strong>Autonomie</strong> : mener seul un projet de bout en bout, du code au déploiement.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">08</span> Compétences mobilisées</h2>
                <div class="competences-grid">
                    <div class="competence-card">
                        <div class="comp-title">Développer une application full-stack</div>
                        <ul><li>API REST FastAPI et interface Next.js, avec rôles et authentification.</li></ul>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Intégrer un modèle d'IA (RAG)</div>
                        <ul><li>Recherche vectorielle pgvector, reclassement et prompt protégé contre l'injection.</li></ul>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Interconnecter des systèmes</div>
                        <ul><li>Passerelle vers l'API REST de GLPI, avec un mode test sans écriture.</li></ul>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Déployer et conteneuriser</div>
                        <ul><li>Docker Compose autonome pour une installation chez le client, déploiement sur Render.</li></ul>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Protéger les données</div>
                        <ul><li>Purges RGPD planifiées, secrets en variables d'environnement, limitation de débit.</li></ul>
                    </div>
                </div>
            </section>

        </div>

<?php include __DIR__ . '/../../inc/related-projects.php'; ?>

    </main>

<?php include __DIR__ . '/../../inc/footer.php'; ?>
