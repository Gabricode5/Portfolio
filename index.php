<?php
$base = '';
require __DIR__ . '/lib/common.php';
$pageTitle = 'Gabriel Guery | Élève ingénieur IA';
include __DIR__ . '/inc/header.php';
?>

    <main>
        <section class="hero-section">
            <div class="hero-content">
                <h1 class="visually-hidden">Portfolio Gabriel Guery - Élève ingénieur IA</h1>
                <h2 class="hero-title">Bonjour, je m'appelle<br><span class="typewriter-text hero-name-gradient" data-text="Gabriel">Gabriel</span></h2>
                <p class="hero-subtitle"><span class="hero-tag">// </span>Élève ingénieur IA</p>
                <div class="social-links">
                    <a href="https://github.com/Gabricode5" target="_blank" rel="noopener">GitHub</a>
                    <a href="https://www.linkedin.com/in/gabriel-guery-245717290/" target="_blank" rel="noopener">LinkedIn</a>
                    <a href="mailto:gabriel.guery10@gmail.com">Mail</a>
                    <a href="assets/cv-gabriel-guery.pdf" target="_blank">CV</a>
                </div>
            </div>
            <div class="hero-description">
                <p>Élève ingénieur à l'ECE Paris, je suis en alternance chez <strong>Thales</strong>.</p>
                <p>Après un BTS SIO puis un Bachelor « Développeur en Intelligence Artificielle » à l'ECE Rennes, je poursuis en cycle ingénieur pour approfondir le machine learning, l'IA générative et le développement de systèmes fiables.</p>
                <p>Enthousiasmé par la technologie, je souhaite contribuer à des projets ambitieux à fort impact social et technologique, combinant performance et innovation.</p>
            </div>
        </section>

        <section id="parcours" class="parcours-section reveal">
            <h2 class="section-title">Mon parcours</h2>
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
            <h2 class="section-title">Mes projets</h2>
            <?php include __DIR__ . '/inc/project-cards.php'; ?>
        </section>

        <section id="competences" class="skills-section reveal">
            <h2 class="section-title">Mes compétences</h2>
            <div class="skills-grid">
                <div class="skills-category">
                    <h3>IA &amp; Machine learning</h3>
                    <div class="skill-badges">
                        <span class="skill-badge">PyTorch</span>
                        <span class="skill-badge">Hugging Face</span>
                        <span class="skill-badge">RAG</span>
                        <span class="skill-badge">Embeddings</span>
                        <span class="skill-badge">Mistral AI</span>
                        <span class="skill-badge">Ollama</span>
                        <span class="skill-badge">MediaPipe</span>
                    </div>
                </div>
                <div class="skills-category">
                    <h3>Back-end &amp; données</h3>
                    <div class="skill-badges">
                        <span class="skill-badge">Python</span>
                        <span class="skill-badge">FastAPI</span>
                        <span class="skill-badge">PHP</span>
                        <span class="skill-badge">PostgreSQL</span>
                        <span class="skill-badge">pgvector</span>
                        <span class="skill-badge">MySQL</span>
                        <span class="skill-badge">REST API</span>
                    </div>
                </div>
                <div class="skills-category">
                    <h3>Front-end &amp; outils</h3>
                    <div class="skill-badges">
                        <span class="skill-badge">Next.js</span>
                        <span class="skill-badge">TypeScript</span>
                        <span class="skill-badge">Vue.js</span>
                        <span class="skill-badge">Streamlit</span>
                        <span class="skill-badge">Docker</span>
                        <span class="skill-badge">Git</span>
                        <span class="skill-badge">Figma</span>
                    </div>
                </div>
            </div>
            <div class="comp-link">
                <a href="<?= LIEN_COMPETENCES ?>" target="_blank" rel="noopener">Feuille de compétences</a>
            </div>
        </section>

        <section id="certifications" class="certifications-section reveal">
            <h2 class="section-title">Mes certifications</h2>
            <div class="certifications-container">
                <div class="certification-card">
                    <h3>Comprendre le Web</h3>
                    <p><strong>Organisme émetteur :</strong> OpenClassrooms</p>
                    <p><strong>Lien :</strong> <a href="assets/certificats/comprendre-le-web.png" target="_blank">Voir le certificat</a></p>
                    <p class="certification-description">Découverte du fonctionnement d'internet, des langages web et des principaux métiers du numérique.</p>
                </div>

                <div class="certification-card">
                    <h3>Créez votre site web avec HTML5 et CSS3</h3>
                    <p><strong>Organisme émetteur :</strong> OpenClassrooms</p>
                    <p><strong>Lien :</strong> <a href="assets/certificats/creer-site-html-css.png" target="_blank">Voir le certificat</a></p>
                    <p class="certification-description">Formation d'initiation au développement web : création de pages avec HTML5, mise en forme en CSS3, responsive design et mise en ligne d'un site.</p>
                </div>

                <div class="certification-card">
                    <h3>Objectif IA : initiez-vous à l'intelligence artificielle</h3>
                    <p><strong>Organisme émetteur :</strong> OpenClassrooms</p>
                    <p><strong>Lien :</strong> <a href="assets/certificats/objectif-ia.png" target="_blank">Voir le certificat</a></p>
                    <p class="certification-description">Introduction à l'intelligence artificielle, ses applications, ses enjeux et les bases du machine learning.</p>
                </div>
            </div>
        </section>

        <section id="veilles" class="veille-section reveal">
            <h2 class="section-title">Mes veilles</h2>
            <div class="card-container">
<?php foreach ($veilles as $slug => $veille): ?>
                <a class="veille-card" href="veilles/<?= $slug ?>/index.php">
                    <div class="card-inner">
                        <h3><?= e($veille['titre']) ?></h3>
                        <div class="card-hover">Découvrir</div>
                    </div>
                </a>
<?php endforeach; ?>
            </div>
        </section>
    </main>

<?php include __DIR__ . '/inc/footer.php'; ?>
