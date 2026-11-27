<?php
$base = '../../';
require __DIR__ . '/../../lib/common.php';
$currentSlug = 'college-neurodiversite';
$pageTitle = (ASSO_NOM_AUTORISE ? 'Site du ' . ASSO_NOM : 'Site associatif accessible') . ' | ' . SITE_AUTEUR;
$nomAsso = ASSO_NOM_AUTORISE ? ASSO_NOM : "l'association";
include __DIR__ . '/../../inc/header.php';
?>

    <main class="project-page">

        <div class="project-hero reveal">
            <a class="project-breadcrumb" href="../../index.php#projets">← Projets</a>
            <h1 class="project-hero-title"><?= ASSO_NOM_AUTORISE ? 'Site web du ' . e(ASSO_NOM) : "Site web accessible pour une association" ?></h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Développeur bénévole</span>
                <span class="project-tag project-tag-date">Sept. 2026 – en cours · Projet associatif</span>
            </div>
            <p class="project-lead">Un site vitrine pensé d'abord pour l'accessibilité, pour une association qui prépare l'ouverture d'un collège-lycée inclusif pour les jeunes neuro-atypiques.</p>
        </div>

        <div class="project-layout">

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">01</span> Contexte &amp; objectifs</h2>
                <div class="block-content">
                    <p><?= ASSO_NOM_AUTORISE ? 'Le <strong>' . e(ASSO_NOM) . '</strong> est une' : 'Il s\'agit d\'une' ?> association loi 1901, fondée par des personnes aux profils neuro-atypiques et neurotypiques. Son projet phare : un <strong>collège-lycée inclusif</strong> pour les jeunes de 10 à 18 ans, y compris les profils TSA, TDAH et DYS.</p>
                    <p>Pour avancer, <?= e($nomAsso) ?> doit convaincre des financeurs : collectivités, ARS, fondations, mécènes. Il lui fallait un site crédible à présenter lors de ces rendez-vous. Avant, elle n'avait que des documents : une fiche projet, un flyer et un brief de contenu.</p>
                    <p>J'ai d'abord réalisé une maquette en page unique, puis j'ai reconstruit le site sous <strong>Astro</strong> pour gérer plusieurs pages et faciliter les mises à jour. L'objectif : un site statique, gratuit à héberger, sans serveur à maintenir, et <strong>exemplaire en accessibilité</strong>, puisqu'il s'adresse en partie à des personnes neuro-atypiques.</p>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">02</span> Ce que j'ai développé</h2>
                <div class="block-content">
                    <ul>
                        <li><strong>Panneau d'accessibilité</strong> : contraste renforcé, taille du texte, police adaptée à la dyslexie, mode concentration et réduction des animations, avec des réglages mémorisés.</li>
                        <li><strong>Accessibilité de base</strong> : navigation au clavier, lien d'évitement, focus visibles, contrastes WCAG AA, respect de <code>prefers-reduced-motion</code>.</li>
                        <li><strong>Site multipage</strong> : cinq pages sur un gabarit commun, alimenté par des blocs décrits en données.</li>
                        <li><strong>Contenu centralisé</strong> : tous les textes dans un seul fichier, pour qu'ils soient faciles à retrouver et à modifier.</li>
                        <li><strong>Formulaire de contact sans serveur</strong> : il ouvre la messagerie du visiteur avec un e-mail pré-rempli, et aucune donnée n'est stockée.</li>
                        <li><strong>Responsive et images optimisées</strong> : menu mobile, images WebP avec versions réduites.</li>
                    </ul>
                    <p style="margin-top: 0.8rem;">Je suis le seul développeur du projet. Les textes et les illustrations viennent de l'association.</p>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">03</span> Visuels</h2>
                <div class="project-gallery">
                    <figure class="project-figure">
                        <a class="browser-frame" href="img/accessibilite-modes-actifs.webp" target="_blank">
                            <div class="browser-bar"><i></i><i></i><i></i><span class="browser-url">collegedelaneurodiversite.com/contact</span></div>
                            <img src="img/accessibilite-modes-actifs.webp" alt="Page Contact avec le panneau d'accessibilité ouvert, contraste renforcé et police dyslexie activés" loading="lazy">
                        </a>
                        <figcaption>Le panneau d'accessibilité (en haut à droite), avec le contraste renforcé et la police dyslexie activés.</figcaption>
                    </figure>
                    <div class="gallery-device">
                        <figure class="project-figure">
                            <a class="browser-frame" href="img/pedagogie-cartes.webp" target="_blank">
                                <div class="browser-bar"><i></i><i></i><i></i><span class="browser-url">collegedelaneurodiversite.com/college</span></div>
                                <img src="img/pedagogie-cartes.webp" alt="Section « Pour quoi faire ? » avec six cartes de couleur sur la pédagogie" loading="lazy">
                            </a>
                            <figcaption>Blocs de contenu générés à partir des données (page Le collège-lycée).</figcaption>
                        </figure>
                        <figure class="project-figure">
                            <a class="phone-frame" href="img/version-mobile.webp" target="_blank">
                                <img src="img/version-mobile.webp" alt="Page Contact sur mobile" loading="lazy">
                            </a>
                            <figcaption>Version mobile.</figcaption>
                        </figure>
                    </div>
                </div>
<?php if (ASSO_NOM_AUTORISE): ?>
                <div class="doc-grid" style="margin-top: 1.2rem;">
                    <a class="doc-card" href="https://www.collegedelaneurodiversite.com/" target="_blank" rel="noopener">
                        <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        Site en production
                    </a>
                    <a class="doc-card" href="https://github.com/Gabricode5/NeuroHub_Site" target="_blank" rel="noopener">
                        <svg class="doc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                        Code source GitHub
                    </a>
                </div>
<?php endif; ?>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">04</span> Architecture</h2>
                <div class="archi-flow">
                    <div class="archi-step"><strong>Contenus</strong><span>textes, menu et couleurs centralisés</span></div>
                    <div class="archi-arrow" aria-hidden="true">→</div>
                    <div class="archi-step is-highlight"><strong>Gabarit commun</strong><span>composants Astro pilotés par les données</span></div>
                    <div class="archi-arrow" aria-hidden="true">→</div>
                    <div class="archi-step"><strong>Build</strong><span>HTML statique généré par Astro</span></div>
                    <div class="archi-arrow" aria-hidden="true">→</div>
                    <div class="archi-step"><strong>Hébergement</strong><span>statique, sans serveur ni base de données</span></div>
                </div>
                <p class="archi-caption" style="margin-bottom: 0;">Modifier un texte revient à changer une ligne dans un fichier, sans toucher aux pages.</p>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">05</span> Organisation</h2>
                <div class="block-content">
                    <p>La présidente de l'association est mon interlocutrice principale : elle valide les choix et tranche le périmètre. Nous faisons le point en réunion ou en visio, et les contenus me sont transmis sous forme de documents partagés.</p>
                    <p>J'ai structuré le travail avec une <strong>roadmap par phases</strong> qui sépare deux rôles : l'association décide et rédige les contenus, je propose la structure, j'intègre et je garantis la qualité technique. J'y consacre 1 à 3 heures par semaine.</p>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">06</span> Technologies utilisées</h2>
                <div class="skill-badges" style="justify-content: flex-start;">
                    <span class="skill-badge">Astro</span>
                    <span class="skill-badge">TypeScript</span>
                    <span class="skill-badge">Tailwind CSS</span>
                    <span class="skill-badge">HTML / CSS</span>
                    <span class="skill-badge">JavaScript</span>
                    <span class="skill-badge">axe-core</span>
                    <span class="skill-badge">Lighthouse</span>
                    <span class="skill-badge">Git</span>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">07</span> Ressenti personnel</h2>
                <div class="block-content">
                    <p>Ce projet m'a appris à développer pour une vraie structure, avec ses délais et ses priorités. Le défi n'était pas technique : il fallait obtenir des contenus, faire trancher des choix et ne jamais montrer de page vide à un financeur. J'ai aussi compris que l'accessibilité n'est pas une option quand le public est concerné en premier lieu.</p>
                    <ul>
                        <li><strong>Travailler avec des non-techniciens</strong> : traduire les besoins en pages et expliquer simplement ce qui dépend de moi ou de l'association.</li>
                        <li><strong>Accessibilité</strong> : passer de la théorie à des tests réels (clavier, contrastes, animations réduites).</li>
                        <li><strong>Contraintes de budget</strong> : choisir un site statique gratuit à héberger et sans maintenance.</li>
                        <li><strong>Engagement</strong> : mettre mes compétences au service d'un projet qui a du sens pour moi.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">08</span> Compétences mobilisées</h2>
                <div class="competences-grid">
                    <div class="competence-card">
                        <div class="comp-title">Développement front-end</div>
                        <ul><li>Site multipage Astro, TypeScript et Tailwind, composants réutilisables et gabarit piloté par les données.</li></ul>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Accessibilité numérique</div>
                        <ul><li>Panneau de réglages, contrastes WCAG AA, audits axe-core et Lighthouse.</li></ul>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Gestion de projet</div>
                        <ul><li>Roadmap par phases, séparation claire des responsabilités, intégration des retours.</li></ul>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Optimisation et mise en ligne</div>
                        <ul><li>Images WebP avec versions réduites, build statique sur un nom de domaine dédié.</li></ul>
                    </div>
                </div>
            </section>

        </div>

<?php include __DIR__ . '/../../inc/related-projects.php'; ?>

    </main>

<?php include __DIR__ . '/../../inc/footer.php'; ?>
