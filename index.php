<?php
$base = '';
require __DIR__ . '/lib/common.php';
$pageTitle = 'Gabriel Guery | Élève ingénieur IA';
include __DIR__ . '/inc/header.php';
?>

    <main>
        <section class="hero-section">
            <div class="hero-content">
                <div class="hero-identity">
                    <img class="hero-photo" src="assets/photo-gabriel-guery.webp" alt="Portrait de Gabriel Guery" width="200" height="200">
                    <p class="hero-status"><span class="status-dot" aria-hidden="true"></span>En alternance chez Thales</p>
                </div>
                <h1 class="hero-title">Gabriel Guery</h1>
                <p class="hero-lead">Élève ingénieur en intelligence artificielle à l'ECE Paris. Je conçois des applications d'IA : recherche sémantique, agents conversationnels, vision par ordinateur.</p>
                <p class="hero-text">Après un BTS SIO puis un Bachelor « Développeur en Intelligence Artificielle » à l'ECE Rennes, je poursuis en cycle ingénieur pour approfondir le machine learning, l'IA générative et le développement de systèmes fiables.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="assets/cv-gabriel-guery.pdf" target="_blank">Voir mon CV</a>
                    <a class="btn" href="mailto:gabriel.guery10@gmail.com">Me contacter</a>
                </div>
            </div>
            <figure class="hero-visual">
                <p class="hero-visual-label">Projet à la une</p>
                <a class="tiqia-preview" href="projets/tiqia-support-ia/index.php" aria-label="Aperçu de Tiqia : l'assistant répond à une question récurrente en citant sa source, puis transmet à un conseiller humain, avec le contexte, la demande qu'il ne peut pas traiter">
                    <div class="tiqia-head" aria-hidden="true">
                        <img src="projets/tiqia-support-ia/img/logo-tiqia-symbole.webp" alt="" width="28" height="28">
                        <span class="tiqia-name">Tiqia</span>
                        <span class="tiqia-sub">Assistant support</span>
                    </div>
                    <div class="tiqia-thread" aria-hidden="true">
                        <p class="msg msg-user">Où en est ma commande ?</p>
                        <div class="msg msg-bot">
                            <p>Les commandes partent sous <b>48 h ouvrées</b>. Vous suivez la vôtre dans <b>Mon compte → Commandes</b>, avec le lien du transporteur.</p>
                            <span class="msg-source">Source · FAQ livraison</span>
                        </div>
                        <p class="msg msg-user">Mon colis est arrivé abîmé, je voudrais un remboursement.</p>
                        <div class="msg msg-bot">
                            <p>Je ne peux pas traiter un remboursement moi-même. Je transmets votre demande à un conseiller, avec notre échange.</p>
                            <span class="msg-escalade"><span class="status-dot"></span>Transmis à un conseiller · avec le contexte</span>
                        </div>
                    </div>
                    <div class="tiqia-input" aria-hidden="true">Votre question</div>
                </a>
                <figcaption>
                    <p class="hero-visual-text"><strong>Tiqia</strong>, l'assistant de support client que j'ai conçu : il répond aux questions récurrentes à partir de la documentation de l'entreprise, et passe la main à un humain quand il ne sait pas.</p>
                    <span class="hero-visual-meta"><span>Chef de projet &amp; développeur · 2026</span><a href="projets/tiqia-support-ia/index.php">Voir le projet →</a></span>
                </figcaption>
            </figure>
        </section>

        <section id="parcours" class="parcours-section reveal">
            <h2 class="section-title">Parcours</h2>
            <div class="parcours-grid">
                <div class="parcours-col">
                    <h3 class="parcours-col-title">Expériences</h3>
                    <?php $entrees = $experiences; include __DIR__ . '/inc/timeline.php'; ?>
                </div>
                <div class="parcours-stack">
                    <div class="parcours-col">
                        <h3 class="parcours-col-title">Formation</h3>
                        <?php $entrees = $formations; include __DIR__ . '/inc/timeline.php'; ?>
                    </div>
                    <div class="parcours-col">
                        <h3 class="parcours-col-title">Engagement associatif</h3>
                        <?php $entrees = $engagements; include __DIR__ . '/inc/timeline.php'; ?>
                    </div>
                </div>
            </div>
        </section>

        <section id="projets" class="projects-section reveal">
            <h2 class="section-title">Projets</h2>
            <?php include __DIR__ . '/inc/project-cards.php'; ?>
        </section>

        <section id="competences" class="skills-section reveal">
            <h2 class="section-title">Compétences</h2>
            <div class="skills-grid">
                <div class="skills-category">
                    <h3>IA &amp; data</h3>
                    <div class="skill-badges">
                        <span class="skill-badge">RAG</span>
                        <span class="skill-badge">LLM</span>
                        <span class="skill-badge">IA souveraine</span>
                        <span class="skill-badge">Mistral AI</span>
                        <span class="skill-badge">pgvector</span>
                        <span class="skill-badge">Embeddings</span>
                        <span class="skill-badge">Deep learning</span>
                        <span class="skill-badge">PyTorch</span>
                        <span class="skill-badge">Hugging Face</span>
                        <span class="skill-badge">Ollama</span>
                        <span class="skill-badge">MediaPipe</span>
                        <span class="skill-badge">Prompt engineering</span>
                    </div>
                </div>
                <div class="skills-category">
                    <h3>Langages</h3>
                    <div class="skill-badges">
                        <span class="skill-badge">Python</span>
                        <span class="skill-badge">SQL</span>
                        <span class="skill-badge">C++</span>
                        <span class="skill-badge">C#</span>
                        <span class="skill-badge">R</span>
                        <span class="skill-badge">TypeScript</span>
                        <span class="skill-badge">PHP</span>
                    </div>
                </div>
                <div class="skills-category">
                    <h3>Web &amp; frameworks</h3>
                    <div class="skill-badges">
                        <span class="skill-badge">FastAPI</span>
                        <span class="skill-badge">Node.js</span>
                        <span class="skill-badge">Next.js</span>
                        <span class="skill-badge">React</span>
                        <span class="skill-badge">Vue.js</span>
                        <span class="skill-badge">Streamlit</span>
                        <span class="skill-badge">HTML / CSS</span>
                    </div>
                </div>
                <div class="skills-category">
                    <h3>Outils &amp; DevOps</h3>
                    <div class="skill-badges">
                        <span class="skill-badge">Docker</span>
                        <span class="skill-badge">Git</span>
                        <span class="skill-badge">GitHub</span>
                        <span class="skill-badge">GitLab</span>
                        <span class="skill-badge">n8n</span>
                        <span class="skill-badge">PostgreSQL</span>
                        <span class="skill-badge">MySQL</span>
                        <span class="skill-badge">Figma</span>
                    </div>
                </div>
            </div>
            <div class="comp-link">
                <a href="<?= LIEN_COMPETENCES ?>" target="_blank" rel="noopener">Feuille de compétences</a>
            </div>
        </section>

        <section id="certifications" class="certifications-section reveal">
            <h2 class="section-title">Certifications</h2>
            <div class="certifications-container">
                <div class="certification-card">
                    <h3>Comprendre le Web</h3>
                    <p class="certification-meta">OpenClassrooms</p>
                    <p class="certification-description">Découverte du fonctionnement d'internet, des langages web et des principaux métiers du numérique.</p>
                    <a class="text-link" href="assets/certificats/comprendre-le-web.png" target="_blank">Voir le certificat</a>
                </div>

                <div class="certification-card">
                    <h3>Créez votre site web avec HTML5 et CSS3</h3>
                    <p class="certification-meta">OpenClassrooms</p>
                    <p class="certification-description">Formation d'initiation au développement web : création de pages avec HTML5, mise en forme en CSS3, responsive design et mise en ligne d'un site.</p>
                    <a class="text-link" href="assets/certificats/creer-site-html-css.png" target="_blank">Voir le certificat</a>
                </div>

                <div class="certification-card">
                    <h3>Objectif IA : initiez-vous à l'intelligence artificielle</h3>
                    <p class="certification-meta">OpenClassrooms</p>
                    <p class="certification-description">Introduction à l'intelligence artificielle, ses applications, ses enjeux et les bases du machine learning.</p>
                    <a class="text-link" href="assets/certificats/objectif-ia.png" target="_blank">Voir le certificat</a>
                </div>

                <div class="certification-card">
                    <h3>Prompt Engineering, niveau 1</h3>
                    <p class="certification-meta">DataScientest</p>
                    <p class="certification-description">Certification sur la conception de prompts pour les modèles de langage.</p>
                </div>
            </div>
        </section>

        <section id="veilles" class="veille-section reveal">
            <h2 class="section-title">Veilles</h2>
            <div class="card-container">
<?php $n = 0; foreach ($veilles as $slug => $veille): $n++; ?>
                <a class="veille-card" href="veilles/<?= $slug ?>/index.php">
                    <h3><?= e($veille['titre']) ?></h3>
                    <span class="card-meta"><span>Veille <?= sprintf('%02d', $n) ?></span><span>Lire →</span></span>
                </a>
<?php endforeach; ?>
            </div>
        </section>
    </main>

<?php include __DIR__ . '/inc/footer.php'; ?>
