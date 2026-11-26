<?php
$base = '../../';
require __DIR__ . '/../../lib/common.php';
$currentSlug = 'projets-bts';
$pageTitle = "Projets BTS — M2L & Toiles Solidaires | " . SITE_AUTEUR;
include __DIR__ . '/../../inc/header.php';
?>

    <main class="project-page">

        <!-- ===== PROJET 1 : M2L ===== -->
        <div class="project-hero reveal">
            <a class="project-breadcrumb" href="../../index.php#projets">← Projets</a>
            <h1 class="project-hero-title">Informatisation M2L</h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Projet BTS</span>
                <span class="project-tag project-tag-date">Semestre 1</span>
            </div>
        </div>

        <div class="project-layout">

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">01</span> Contexte & Objectifs</h2>
                <div class="block-content">
                    <p>La <strong>Maison des Ligues de Lorraine (M2L)</strong> a pour mission de fournir des espaces et des services aux différentes ligues sportives régionales. Structure financée par le Conseil Régional de Lorraine, dont l'administration est déléguée au CROSL.</p>
                    <p>L'objectif était de concevoir un devis matériel informatique adapté aux besoins de l'organisation, ainsi qu'une feuille de route pour la mise en place des équipements.</p>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">02</span> Équipe</h2>
                <div class="team-grid">
                    <span class="team-member">Thaisa Rousseau</span>
                    <span class="team-member">Nicolas Vilain-Van Compernolle</span>
                    <span class="team-member">Gabriel Guery</span>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">03</span> Outils utilisés</h2>
                <div class="skill-badges" style="justify-content: flex-start;">
                    <span class="skill-badge">Google Docs</span>
                    <span class="skill-badge">Google Drive</span>
                    <span class="skill-badge">Google Sheets</span>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">04</span> Réalisations</h2>
                <div class="doc-grid">
                    <a class="doc-card" href="https://docs.google.com/document/d/1gRn0DwwoTRtgSut9531JmwVI9qwX-Dt1/edit" target="_blank" rel="noopener">
                        <span class="doc-icon">💻</span>
                        Devis matériel
                    </a>
                    <a class="doc-card" href="https://docs.google.com/document/d/1NA7lz-r_LTmpKD5G43cNLgj3uClhFH_a/edit" target="_blank" rel="noopener">
                        <span class="doc-icon">🗺️</span>
                        Feuille de route
                    </a>
                    <a class="doc-card" href="https://docs.google.com/document/d/17E98uR0ReY2JtATKQoStwSDeZ49-FHsk/edit" target="_blank" rel="noopener">
                        <span class="doc-icon">📄</span>
                        Rendu final
                    </a>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">05</span> Ressenti Personnel</h2>
                <div class="block-content">
                    <p>Ce projet a été une expérience enrichissante sur les plans technique et personnel. Il m'a permis de mieux comprendre les besoins d'une organisation et de proposer des solutions adaptées.</p>
                    <ul>
                        <li>Meilleure compréhension des enjeux liés à la <strong>gestion des ressources numériques</strong>.</li>
                        <li>Renforcement des compétences en <strong>gestion de projet</strong> et coordination d'équipe.</li>
                        <li>Prise de conscience de l'importance de la <strong>documentation</strong> et des référentiels.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">06</span> Compétences validées</h2>
                <div class="competences-grid">
                    <a class="competence-card" href="<?= LIEN_COMPETENCES ?>" target="_blank" rel="noopener">
                        <div class="comp-code">B1.1</div>
                        <div class="comp-title">Gérer le patrimoine informatique</div>
                        <ul>
                            <li>Recenser et identifier les ressources numériques</li>
                            <li>Exploiter des référentiels et normes</li>
                            <li>Gérer des sauvegardes</li>
                        </ul>
                    </a>
                </div>
            </section>

        </div>

        <hr class="project-divider">

        <!-- ===== PROJET 2 : TOILES SOLIDAIRES ===== -->
        <div class="project-hero reveal">
            <h1 class="project-hero-title">Toiles Solidaires</h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Projet BTS</span>
                <span class="project-tag project-tag-date">Semestre 2</span>
            </div>
        </div>

        <div class="project-layout">

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">01</span> Contexte & Objectifs</h2>
                <div class="block-content">
                    <p>Plateforme web de mise en relation d'<strong>artistes</strong> et d'acheteurs/collectionneurs d'art, permettant de promouvoir des œuvres associées à des causes à défendre.</p>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">02</span> Équipe</h2>
                <div class="team-grid">
                    <span class="team-member">Camille Choplain</span>
                    <span class="team-member">Clement Riviere</span>
                    <span class="team-member">Gabriel Guery</span>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">03</span> Technologies utilisées</h2>
                <div class="skill-badges" style="justify-content: flex-start;">
                    <span class="skill-badge">PHP</span>
                    <span class="skill-badge">HTML</span>
                    <span class="skill-badge">CSS</span>
                    <span class="skill-badge">PostgreSQL</span>
                    <span class="skill-badge">PgAdmin</span>
                    <span class="skill-badge">Figma</span>
                    <span class="skill-badge">GitLab</span>
                    <span class="skill-badge">VS Code</span>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">04</span> Réalisations</h2>
                <div class="doc-grid">
                    <a class="doc-card" href="https://etu.bts-malraux72.net/~g.guery/E6/app1/siteAspin/maquette/accueil.png" target="_blank" rel="noopener">
                        <span class="doc-icon">🎨</span>
                        Maquette Figma
                    </a>
                    <a class="doc-card" href="https://etu.bts-malraux72.net/~g.guery/E6/app1/siteAspin/maquette/charte_graphique.png" target="_blank" rel="noopener">
                        <span class="doc-icon">🖌️</span>
                        Charte graphique
                    </a>
                    <a class="doc-card" href="https://etu.bts-malraux72.net/~g.guery/E6/app1/siteAspin/plantUmL/schema_bdd.png" target="_blank" rel="noopener">
                        <span class="doc-icon">🗄️</span>
                        Schéma BDD
                    </a>
                    <a class="doc-card" href="https://etu.bts-malraux72.net/~g.guery/E6/app1/siteAspin/src/" target="_blank" rel="noopener">
                        <span class="doc-icon">🌐</span>
                        Site web
                    </a>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">05</span> Ressenti Personnel</h2>
                <div class="block-content">
                    <p>Ce projet m'a permis de développer mes compétences techniques tout en collaborant avec une équipe dynamique, tout en prenant en charge la coordination du groupe.</p>
                    <ul>
                        <li>Renforcement des compétences en <strong>développement web PHP</strong> et gestion de BDD PostgreSQL.</li>
                        <li>Expérience concrète de <strong>travail en équipe</strong> avec répartition claire des tâches.</li>
                        <li>Prise de conscience de l'importance de <strong>l'ergonomie et du design</strong>.</li>
                    </ul>
                </div>
            </section>

            <section class="project-block reveal">
                <h2 class="block-title"><span class="block-number">06</span> Compétences validées</h2>
                <div class="competences-grid">
                    <a class="competence-card" href="<?= LIEN_COMPETENCES ?>" target="_blank" rel="noopener">
                        <div class="comp-code">B1.3</div>
                        <div class="comp-title">Développement de la présence en ligne de l'organisation</div>
                        <ul>
                            <li>Valorisation de l'image de l'organisation</li>
                            <li>Évolution d'un site Web</li>
                        </ul>
                    </a>
                </div>
            </section>

        </div>

<?php include __DIR__ . '/../../inc/related-projects.php'; ?>

    </main>

<?php include __DIR__ . '/../../inc/footer.php'; ?>
