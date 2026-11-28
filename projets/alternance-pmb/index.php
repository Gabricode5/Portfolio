<?php
$base = '../../';
require __DIR__ . '/../../lib/common.php';
$currentSlug = 'alternance-pmb';
$pageTitle = "Alternance PMB Services | " . SITE_AUTEUR;
include __DIR__ . '/../../inc/header.php';
$iconeLien = '<svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>';
?>

    <main class="project-page">

        <!-- ===== PROJET 1 : PMB SAV ===== -->
        <div class="project-hero">
            <a class="project-breadcrumb" href="../../index.php#projets">← Projets</a>
            <h1 class="project-hero-title">PMB Services — SAV</h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Alternance</span>
                <span class="project-tag project-tag-date">Juil. 2024 – janv. 2025 · BTS SIO</span>
            </div>
            <p class="project-lead">Assistance technique aux clients de PMB, un logiciel libre de gestion documentaire : tickets, questions techniques et demandes d'évolution.</p>
            <ul class="project-stack" aria-label="Outils">
                <li class="skill-badge">MyPMB</li>
                <li class="skill-badge">PMBpro</li>
                <li class="skill-badge">PhpMyAdmin</li>
                <li class="skill-badge">SQL</li>
            </ul>
        </div>

        <div class="project-sections">

            <section class="project-section">
                <h2 class="block-title"><span class="block-number">01</span> Le contexte</h2>
                <div class="block-content">
                    <p>J'ai effectué mon alternance au sein de l'entreprise <strong>PMB Services</strong>, qui édite et développe PMB, un outil de référence de gestion documentaire 100 % libre.</p>
                    <p>En tant que membre du <strong>Pôle SAV</strong>, j'étais chargé de répondre aux demandes des clients concernant les services qu'ils ont acquis : gestion des tickets, questions techniques et besoins d'assistance.</p>
                </div>
                <h3 class="block-heading">Documents</h3>
                <div class="doc-grid">
                    <a class="doc-card" href="img/schema-structure-interne.png" target="_blank" rel="noopener">
                        <?= $iconeLien ?>
                        Schéma de la structure interne
                    </a>
                    <a class="doc-card" href="img/schema-bdd-pmb.png" target="_blank" rel="noopener">
                        <?= $iconeLien ?>
                        Schéma de la base PMB
                    </a>
                </div>
            </section>

            <section class="project-section">
                <h2 class="block-title"><span class="block-number">02</span> Ce que j'en retiens</h2>
                <div class="block-content">
                    <p>Le Pôle SAV m'a fait découvrir les enjeux de la gestion des demandes clients et ce qu'exige un service d'assistance technique efficace.</p>
                    <ul>
                        <li><strong>Communication</strong> : expliquer clairement une solution à un client.</li>
                        <li><strong>Priorités et urgences</strong> : trier et traiter les tickets selon leur impact.</li>
                        <li><strong>Collaboration inter-pôles</strong> : savoir quand et à qui transmettre une demande.</li>
                    </ul>
                </div>
                <h3 class="block-heading">Compétences du référentiel BTS SIO</h3>
                <div class="competences-grid is-grid">
                    <a class="competence-card" href="<?= LIEN_COMPETENCES ?>" target="_blank" rel="noopener">
                        <div class="comp-code">B1.2</div>
                        <div class="comp-title">Répondre aux incidents et aux demandes d'assistance et d'évolution</div>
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
        <div class="project-hero">
            <h2 class="project-hero-title">PMB Services — DEV</h2>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Alternance</span>
                <span class="project-tag project-tag-date">Janv. – juil. 2025 · BTS SIO</span>
            </div>
            <p class="project-lead">Une application web d'IA pour exploiter les bases de connaissances internes : aider le support à diagnostiquer, retrouver l'information et rédiger les réponses.</p>
            <ul class="project-stack" aria-label="Technologies">
                <li class="skill-badge">PHP</li>
                <li class="skill-badge">Vue.js</li>
                <li class="skill-badge">Fat-Free</li>
                <li class="skill-badge">JSON</li>
                <li class="skill-badge">MySQL</li>
                <li class="skill-badge">MariaDB</li>
                <li class="skill-badge">Mistral AI</li>
                <li class="skill-badge">Figma</li>
                <li class="skill-badge">Beesbusy</li>
            </ul>
        </div>

        <section class="project-showcase is-narrow" aria-label="Architecture">
            <figure class="project-figure">
                <a href="img/schema-architecture.png" target="_blank"><img src="img/schema-architecture.png" alt="Schéma d'architecture de l'application" class="project-image" loading="lazy"></a>
                <figcaption>Architecture de l'application.</figcaption>
            </figure>
        </section>

        <div class="project-sections">

            <section class="project-section">
                <h2 class="block-title"><span class="block-number">01</span> Le problème</h2>
                <div class="block-content">
                    <p>Les informations du support étaient stockées de façon désorganisée dans <strong>MyPMB</strong>, ce qui rendait les recherches lentes et peu fluides.</p>
                    <p>L'objectif : un outil d'aide au diagnostic et de recherche d'information, pour soutenir l'assistance technique et faciliter l'accès aux connaissances pour les collaborateurs.</p>
                </div>
            </section>

            <section class="project-section">
                <h2 class="block-title"><span class="block-number">02</span> Ce que j'ai construit</h2>
                <div class="block-content">
                    <ul>
                        <li><strong>Aide au diagnostic</strong> : analyse des symptômes et proposition de diagnostics.</li>
                        <li><strong>Recherche rapide</strong> dans les bases de connaissances internes.</li>
                        <li><strong>Aide à la rédaction</strong> : génération et correction de réponses clients.</li>
                    </ul>
                </div>
                <h3 class="block-heading">Documents</h3>
                <div class="doc-grid">
                    <a class="doc-card" href="img/cahier-des-charges.pdf" target="_blank" rel="noopener">
                        <?= $iconeLien ?>
                        Cahier des charges
                    </a>
                    <a class="doc-card" href="img/diagramme-classes.png" target="_blank" rel="noopener">
                        <?= $iconeLien ?>
                        Diagramme de classes
                    </a>
                    <a class="doc-card" href="img/maquette-intelligator.pdf" target="_blank" rel="noopener">
                        <?= $iconeLien ?>
                        Maquette Intelligator
                    </a>
                </div>
            </section>

            <section class="project-section">
                <h2 class="block-title"><span class="block-number">03</span> Ce que j'en retiens</h2>
                <div class="block-content">
                    <p>Ce projet a été ma première intégration de l'IA dans une application web en entreprise.</p>
                    <ul>
                        <li><strong>Intégration de l'IA</strong> dans une application web existante.</li>
                        <li><strong>PHP, Vue.js</strong> et le framework Fat-Free.</li>
                        <li><strong>Conception de bases relationnelles</strong> avec MariaDB.</li>
                        <li><strong>Figma</strong> pour maquetter les interfaces avant de les développer.</li>
                    </ul>
                </div>
                <h3 class="block-heading">Compétences du référentiel BTS SIO</h3>
                <div class="competences-grid is-grid">
                    <a class="competence-card" href="<?= LIEN_COMPETENCES ?>" target="_blank" rel="noopener">
                        <div class="comp-code">B1.3.3</div>
                        <div class="comp-title">Participer à l'évolution d'un site Web exploitant les données de l'organisation</div>
                    </a>
                    <a class="competence-card" href="<?= LIEN_COMPETENCES ?>" target="_blank" rel="noopener">
                        <div class="comp-code">B1.4</div>
                        <div class="comp-title">Travailler en mode projet</div>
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
