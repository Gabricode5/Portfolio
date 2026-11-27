<?php
$base = '../../';
require __DIR__ . '/../../lib/common.php';
$currentSlug = 'alternance-pmb';
$pageTitle = "Alternance PMB Services | " . SITE_AUTEUR;
include __DIR__ . '/../../inc/header.php';
?>

    <main class="project-page">

        <!-- ===== PROJET 1 : PMB SAV ===== -->
        <div class="project-hero reveal">
            <a class="project-breadcrumb" href="../../index.php#projets">← Projets</a>
            <h1 class="project-hero-title">PMB Services — SAV</h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Alternance</span>
                <span class="project-tag project-tag-date">Juil. 2024 – janv. 2025 · BTS SIO</span>
            </div>
        </div>

        <div class="project-layout">

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">01</span> Contexte & Objectifs</h2>
                <div class="block-content">
                    <p>J'effectue mon alternance au sein de l'entreprise <strong>PMB Services</strong>, qui édite et développe PMB, un outil de référence de gestion documentaire 100 % libre.</p>
                    <p>En tant que membre du <strong>Pôle SAV</strong>, je suis chargé de répondre aux demandes des clients concernant les services qu'ils ont acquis — gestion des tickets, questions techniques et besoins d'assistance.</p>
                    <div class="doc-grid" style="margin-top: 1.2rem;">
                        <a class="doc-card" href="img/schema-structure-interne.png" target="_blank" rel="noopener">
                            <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                            Schéma structure interne
                        </a>
                        <a class="doc-card" href="img/schema-bdd-pmb.png" target="_blank" rel="noopener">
                            <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                            Schéma BDD PMB
                        </a>
                    </div>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">02</span> Outils utilisés</h2>
                <div class="skill-badges" style="justify-content: flex-start;">
                    <span class="skill-badge">MyPMB</span>
                    <span class="skill-badge">PMBpro</span>
                    <span class="skill-badge">PhpMyAdmin</span>
                    <span class="skill-badge">SQL</span>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">03</span> Ressenti Personnel</h2>
                <div class="block-content">
                    <p>Travailler au Pôle SAV a été une expérience très enrichissante. J'ai découvert les enjeux liés à la gestion des demandes clients et l'importance d'un service d'assistance technique efficace.</p>
                    <ul>
                        <li>Développement de mes compétences en <strong>communication</strong> lors des échanges clients.</li>
                        <li>Expérience concrète dans la gestion des <strong>priorités et des urgences</strong>.</li>
                        <li>Prise de conscience de l'importance de la <strong>collaboration inter-pôles</strong>.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">04</span> Compétences validées</h2>
                <div class="competences-grid">
                    <a class="competence-card" href="<?= LIEN_COMPETENCES ?>" target="_blank" rel="noopener">
                        <div class="comp-code">B1.2</div>
                        <div class="comp-title">Réponse aux incidents et aux demandes d'assistance et d'évolution</div>
                        <ul>
                            <li>Traiter les demandes concernant les applications</li>
                            <li>Collecter, suivre et orienter des demandes</li>
                        </ul>
                    </a>
                </div>
            </section>

        </div>

        <hr class="project-divider">

        <!-- ===== PROJET 2 : PMB DEV ===== -->
        <div class="project-hero reveal">
            <h1 class="project-hero-title">PMB Services — DEV</h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Alternance</span>
                <span class="project-tag project-tag-date">Janv. – juil. 2025 · BTS SIO</span>
            </div>
        </div>

        <div class="project-layout">

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">01</span> Contexte & Objectifs</h2>
                <div class="block-content">
                    <p class="block-heading">Application Web IA pour l'Exploitation des Bases de Connaissances Internes</p>
                    <p>L'objectif est de créer un outil d'aide au diagnostic et de recherche d'information, destiné à soutenir l'assistance technique et à faciliter l'accès aux connaissances pour les collaborateurs.</p>
                    <p>Actuellement, les informations sont stockées de façon désorganisée dans <strong>MyPMB</strong>, ce qui entraîne des recherches lentes et peu fluides.</p>
                    <p><strong>Fonctionnalités clés :</strong></p>
                    <ul>
                        <li><strong>Aide au diagnostic :</strong> analyse des symptômes et proposition de diagnostics.</li>
                        <li><strong>Recherche rapide</strong> dans les bases de connaissances internes.</li>
                        <li><strong>Aide à la rédaction :</strong> génération et correction de réponses clients.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">02</span> Technologies utilisées</h2>
                <div class="skill-badges" style="justify-content: flex-start;">
                    <span class="skill-badge">PHP</span>
                    <span class="skill-badge">Vue.js</span>
                    <span class="skill-badge">Fat-Free</span>
                    <span class="skill-badge">JSON</span>
                    <span class="skill-badge">MySQL</span>
                    <span class="skill-badge">MariaDB</span>
                    <span class="skill-badge">Mistral AI</span>
                    <span class="skill-badge">Figma</span>
                    <span class="skill-badge">Beesbusy</span>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">03</span> Réalisations</h2>
                <div class="doc-grid">
                    <a class="doc-card" href="img/cahier-des-charges.pdf" target="_blank" rel="noopener">
                        <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        Cahier des charges
                    </a>
                    <a class="doc-card" href="img/schema-architecture.png" target="_blank" rel="noopener">
                        <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        Schéma architecture
                    </a>
                    <a class="doc-card" href="img/diagramme-classes.png" target="_blank" rel="noopener">
                        <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        Diagramme de classe
                    </a>
                    <a class="doc-card" href="img/maquette-intelligator.pdf" target="_blank" rel="noopener">
                        <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        Maquette Intelligator
                    </a>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">04</span> Ressenti Personnel</h2>
                <div class="block-content">
                    <p>Participer au développement d'une application web intégrant l'IA a été une opportunité unique pour approfondir mes compétences techniques et découvrir de nouvelles approches.</p>
                    <ul>
                        <li>Meilleure compréhension de l'<strong>intégration de l'IA</strong> dans une app web.</li>
                        <li>Perfectionnement en <strong>PHP, Vue.js</strong> et le framework Fat-Free.</li>
                        <li>Expérience concrète en <strong>conception de BDD relationnelles</strong> avec MariaDB.</li>
                        <li>Maîtrise de <strong>Figma</strong> pour créer des interfaces utilisateur intuitives.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">05</span> Compétences validées</h2>
                <div class="competences-grid">
                    <a class="competence-card" href="<?= LIEN_COMPETENCES ?>" target="_blank" rel="noopener">
                        <div class="comp-code">B1.3.3</div>
                        <div class="comp-title">Participer à l'évolution d'un site Web exploitant les données de l'organisation</div>
                    </a>
                    <a class="competence-card" href="<?= LIEN_COMPETENCES ?>" target="_blank" rel="noopener">
                        <div class="comp-code">B1.4</div>
                        <div class="comp-title">Travail en mode projet</div>
                        <ul>
                            <li>Analyser les objectifs et les modalités d'organisation d'un projet</li>
                            <li>Planifier les activités</li>
                        </ul>
                    </a>
                    <a class="competence-card" href="<?= LIEN_COMPETENCES ?>" target="_blank" rel="noopener">
                        <div class="comp-code">B1.5</div>
                        <div class="comp-title">Mettre à disposition des utilisateurs un service informatique</div>
                        <ul>
                            <li>Déployer un service</li>
                            <li>Réaliser les tests d'intégration et d'acceptation</li>
                            <li>Accompagner les utilisateurs dans la mise en place</li>
                        </ul>
                    </a>
                </div>
            </section>

        </div>

<?php include __DIR__ . '/../../inc/related-projects.php'; ?>

    </main>

<?php include __DIR__ . '/../../inc/footer.php'; ?>
