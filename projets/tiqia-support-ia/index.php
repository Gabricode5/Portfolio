<?php
$base = '../../';
require __DIR__ . '/../../lib/common.php';
$currentSlug = 'tiqia-support-ia';
$pageTitle = 'Tiqia, assistant de support IA | ' . SITE_AUTEUR;
$pageDescription = "Tiqia : un assistant de support client par IA (RAG) qui répond à partir de la documentation de l'entreprise et passe la main à un humain quand il ne sait pas.";
include __DIR__ . '/../../inc/header.php';
$iconeLien = '<svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>';
?>

    <main class="project-page">

        <div class="project-hero">
            <a class="project-breadcrumb" href="../../index.php#projets">← Projets</a>
            <h1 class="project-hero-title">Tiqia — Assistant de support client par IA</h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Chef de projet &amp; développeur</span>
                <span class="project-tag project-tag-date">2026 · Projet école puis personnel</span>
            </div>
            <p class="project-lead">Une IA qui répond aux clients uniquement à partir de la documentation de l'entreprise, et qui passe la main à un humain quand elle ne sait pas.</p>
            <div class="project-links">
                <a class="btn btn-primary" href="https://tiqia.fr" target="_blank" rel="noopener">Site Tiqia</a>
                <a class="btn" href="https://github.com/Gabricode5/SmartTicket" target="_blank" rel="noopener">Code source</a>
            </div>
            <p class="project-note">Le dépôt GitHub porte l'ancien nom du projet, SmartTicket.</p>
            <ul class="project-stack" aria-label="Technologies">
                <li class="skill-badge">Python</li>
                <li class="skill-badge">FastAPI</li>
                <li class="skill-badge">Next.js</li>
                <li class="skill-badge">TypeScript</li>
                <li class="skill-badge">PostgreSQL</li>
                <li class="skill-badge">pgvector</li>
                <li class="skill-badge">Mistral AI</li>
                <li class="skill-badge">SQLAlchemy</li>
                <li class="skill-badge">Docker Compose</li>
                <li class="skill-badge">Render</li>
            </ul>
        </div>

        <section class="project-showcase" aria-label="Démonstration et chiffres clés">
            <div class="skeleton">
                <video class="project-video" controls preload="none" poster="img/video-presentation-apercu.jpg" width="1280" height="720">
                    <source src="img/video-presentation.mp4" type="video/mp4">
                    Votre navigateur ne lit pas les vidéos. <a href="img/video-presentation.mp4">Télécharger la vidéo</a>.
                </video>
            </div>
            <div class="key-figures">
                <div class="key-figure"><span class="key-figure-value">5</span><span class="key-figure-label">fournisseurs d'IA interchangeables (10 modèles)</span></div>
                <div class="key-figure"><span class="key-figure-value">100 %</span><span class="key-figure-label">des suggestions GLPI validées par un humain</span></div>
                <div class="key-figure"><span class="key-figure-value">~250 Mo</span><span class="key-figure-label">de RAM pour la passerelle GLPI complète</span></div>
                <div class="key-figure"><span class="key-figure-value">324</span><span class="key-figure-label">commits et 26 fichiers de tests</span></div>
            </div>
        </section>

        <div class="project-sections">

            <section class="project-section">
                <h2 class="block-title"><span class="block-number">01</span> Le problème</h2>
                <div class="block-content">
                    <p>Les services clients reçoivent beaucoup de questions répétitives. La réponse existe souvent déjà dans la documentation (FAQ, guides, manuels), mais elle est difficile à retrouver, et les équipes support saturent.</p>
                    <p>Le projet est parti d'un cahier des charges de l'ECE Rennes : un « gestionnaire de tickets intelligent avec assistant virtuel », réalisé en groupe de trois pendant mon Bachelor. Je l'ai ensuite poursuivi seul pour en faire un outil installable chez un client.</p>
                    <p>Mon objectif : une IA qui ne répond qu'à partir de sources réelles. Quand elle ne sait pas, elle transfère la demande à un humain sans perdre le contexte. J'ai ensuite ajouté une passerelle pour la brancher sur <strong>GLPI</strong>, l'outil de helpdesk utilisé par de nombreuses DSI.</p>
                </div>
            </section>

            <section class="project-section">
                <h2 class="block-title"><span class="block-number">02</span> Ce que j'ai construit</h2>
                <div class="block-content">
                    <ul>
                        <li><strong>Chat IA sourcé (RAG)</strong> : l'IA cherche les passages pertinents dans la base de connaissances, puis rédige sa réponse en streaming.</li>
                        <li><strong>Escalade vers un humain</strong> : transfert à un agent SAV, création de ticket, notifications in-app et par email.</li>
                        <li><strong>Base de connaissances</strong> : import de PDF, DOCX, TXT et pages web, découpage, vectorisation et reclassement grâce aux votes « utile / pas utile » des utilisateurs.</li>
                        <li><strong>Passerelle GLPI</strong> : lecture des nouveaux tickets et suggestion de réponse en suivi privé, toujours validée par un technicien.</li>
                        <li><strong>Multi-fournisseurs IA</strong> : Mistral, Gemini, Claude, OpenAI ou Ollama en local.</li>
                        <li><strong>Sécurité et RGPD</strong> : authentification JWT, rôles, limitation de débit, protection contre l'injection de prompt, export et purge des données.</li>
                    </ul>
                </div>

                <h3 class="block-heading">Architecture</h3>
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

                <h3 class="block-heading">Documents</h3>
                <div class="doc-grid">
                    <a class="doc-card" href="img/cahier-des-charges.pdf" target="_blank">
                        <?= $iconeLien ?>
                        Cahier des charges
                    </a>
                    <a class="doc-card" href="img/schema-bdd-initial.png" target="_blank">
                        <?= $iconeLien ?>
                        Schéma BDD initial
                    </a>
                </div>
            </section>

            <section class="project-section">
                <h2 class="block-title"><span class="block-number">03</span> Ce que j'en retiens</h2>
                <div class="block-content">
                    <p>Ce projet m'a fait passer d'un prototype d'école à un produit qu'on pourrait installer chez un client. J'ai appris qu'une IA utile en entreprise, c'est surtout tout ce qu'il y a autour du modèle : la qualité des données, la sécurité, la conformité et la place de l'humain. Le plus formateur a été de concevoir une IA qui ne répond jamais seule au client final dans GLPI.</p>
                </div>
                <div class="competences-grid is-grid">
                    <div class="competence-card">
                        <div class="comp-title">Piloter un projet</div>
                        <p>Mener un groupe de trois du cahier des charges à la soutenance, puis poursuivre seul, du code au déploiement.</p>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Intégrer un modèle d'IA (RAG)</div>
                        <p>Vecteurs, recherche par similarité pgvector, reclassement et prompt protégé contre l'injection.</p>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Développer une application full-stack</div>
                        <p>API REST FastAPI et interface Next.js, avec rôles et authentification.</p>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Interconnecter des systèmes</div>
                        <p>Passerelle vers l'API REST de GLPI, avec un mode test sans écriture.</p>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Déployer et conteneuriser</div>
                        <p>Docker Compose autonome pour une installation chez le client, déploiement sur Render.</p>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Protéger les données</div>
                        <p>Sécurité et RGPD pensés dès la conception : purges planifiées, secrets en variables d'environnement, limitation de débit.</p>
                    </div>
                </div>
            </section>

        </div>

<?php include __DIR__ . '/../../inc/related-projects.php'; ?>

    </main>

<?php include __DIR__ . '/../../inc/footer.php'; ?>
