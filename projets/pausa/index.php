<?php
$base = '../../';
require __DIR__ . '/../../lib/common.php';
$currentSlug = 'pausa';
$pageTitle = 'Pausa, compagnon émotionnel | ' . SITE_AUTEUR;
$pageDescription = "Pausa : un compagnon émotionnel pour les particuliers et les professionnels de santé, présenté au BootCamp IA/Data de Laval Mayenne Technopole.";
include __DIR__ . '/../../inc/header.php';
?>

    <main class="project-page">

        <div class="project-hero">
            <a class="project-breadcrumb" href="../../index.php#projets">← Projets</a>
            <h1 class="project-hero-title">Pausa — Compagnon émotionnel</h1>
            <div class="project-tags">
                <span class="project-tag project-tag-role">Cofondateur</span>
                <span class="project-tag project-tag-date">Projet entrepreneurial avec mon frère · BootCamp IA/Data, Laval Mayenne Technopole</span>
            </div>
            <p class="project-lead">Un compagnon émotionnel pour les moments où ça ne va pas, quand consulter un professionnel n'est pas possible. Pour les particuliers, et pour les professionnels de santé qui suivent leurs patients entre les séances.</p>
            <ul class="project-stack" aria-label="Technologies">
                <li class="skill-badge">Supabase</li>
                <li class="skill-badge">Stripe</li>
                <li class="skill-badge">Vercel</li>
            </ul>
        </div>

        <section class="project-showcase is-split" aria-label="Démonstration">
            <div class="skeleton">
                <video class="project-video" controls preload="none" poster="img/video-pausa-apercu.webp" width="1080" height="1350">
                    <source src="img/video-pausa.mp4" type="video/mp4">
                    Votre navigateur ne lit pas les vidéos. <a href="img/video-pausa.mp4">Télécharger la vidéo</a>.
                </video>
            </div>
            <div class="showcase-side">
                <p class="showcase-intro">La vidéo de présentation suit quatre personnes : une développeuse stressée à 23 h 40, un père de famille fatigué, une infirmière de nuit qui ne dort pas, et une psychologue qui suit ses patients.</p>
                <div class="key-figures">
                    <div class="key-figure"><span class="key-figure-value">30 s</span><span class="key-figure-label">pour le check-in du matin : humeur, émotions, activités</span></div>
                    <div class="key-figure"><span class="key-figure-value">100+</span><span class="key-figure-label">exercices guidés : méditation, respiration, ACT, TCC</span></div>
                    <div class="key-figure"><span class="key-figure-value">14 j</span><span class="key-figure-label">d'analyse IA partagée avec le praticien, avec l'accord du patient</span></div>
                    <div class="key-figure"><span class="key-figure-value">2</span><span class="key-figure-label">publics : particuliers et professionnels de santé</span></div>
                </div>
            </div>
        </section>

        <div class="project-sections">

            <section class="project-section">
                <h2 class="block-title"><span class="block-number">01</span> Le problème</h2>
                <div class="block-content">
                    <p>Entre ne rien faire et aller en thérapie, il n'y a presque rien. D'un côté, des applications de méditation passives, qui demandent une discipline qu'on n'a plus quand on va mal. De l'autre, un système médical qui n'intervient qu'une fois la crise déclarée.</p>
                    <p>Entre les deux, les signaux faibles (sommeil qui change, irritabilité, perte de motivation) passent inaperçus parce que personne ne les mesure. C'est un problème que nous avions observé de près dans notre entourage.</p>
                    <p>Notre cible de départ : les jeunes adultes de 18 à 35 ans qui traversent des difficultés émotionnelles récurrentes, sans forcément vouloir consulter.</p>
                </div>
                <div class="key-figures">
                    <div class="key-figure"><span class="key-figure-value">44 %</span><span class="key-figure-label">des salariés en détresse psychologique, dont 14 % en détresse élevée (Baromètre Empreinte Humaine / OpinionWay, 2023-2024)</span></div>
                    <div class="key-figure"><span class="key-figure-value">110 Md€</span><span class="key-figure-label">par an : coût de la santé mentale en France (OCDE, Panorama de la santé, 2022)</span></div>
                </div>
            </section>

            <section class="project-section">
                <h2 class="block-title"><span class="block-number">02</span> Ce que nous avons construit</h2>
                <div class="block-content">
                    <p>Un MVP fonctionnel, sous forme d'application web SaaS, avec deux espaces.</p>
                </div>
                <h3 class="block-heading">Pour les particuliers</h3>
                <div class="block-content">
                    <ul>
                        <li><strong>Chat émotionnel</strong> : l'utilisateur écrit ce qu'il ressent, l'IA l'écoute et l'aide à agir, par exemple en lançant un exercice de respiration guidé.</li>
                        <li><strong>Check-in du matin</strong> : en 30 secondes, une note d'humeur, des émotions et les activités prévues.</li>
                        <li><strong>Journal et tendances</strong> : l'humeur sur 30 jours, mise en regard des activités (les jours avec sport, par exemple).</li>
                        <li><strong>Bibliothèque d'exercices</strong> : plus de 100 exercices guidés, classés par besoin (sommeil, anxiété, stress, estime de soi, relations).</li>
                    </ul>
                </div>
                <h3 class="block-heading">Pour les professionnels de santé</h3>
                <div class="block-content">
                    <ul>
                        <li><strong>Suivi entre les séances</strong> : la liste des patients avec leur dernière activité (check-in, exercice terminé, tendance).</li>
                        <li><strong>Dossier patient</strong> : humeur, énergie, stress et sommeil, une analyse IA sur 14 jours et les notes de séance du praticien.</li>
                        <li><strong>Exercices assignés</strong> : le praticien envoie un exercice à son patient depuis le dossier.</li>
                        <li><strong>Consentement</strong> : les données ne sont partagées qu'avec l'accord du patient.</li>
                    </ul>
                    <p>Pausa reste un outil de prévention et d'accompagnement, pas de diagnostic médical. Le projet s'est arrêté faute de financement.</p>
                </div>
            </section>

            <section class="project-section">
                <h2 class="block-title"><span class="block-number">03</span> Le bootcamp</h2>
                <div class="block-content">
                    <p>Nous avons présenté Pausa au <strong>BootCamp IA/Data organisé par Laval Mayenne Technopole</strong>, avec un pitch couvrant le problème, la solution, le marché, le positionnement face aux applications existantes (Calm, Headspace, Petit Bambou) et le modèle économique.</p>
                </div>
                <figure class="project-figure">
                    <a href="img/pitch-pausa.webp" target="_blank" class="skeleton"><img src="img/pitch-pausa.webp" alt="Présentation de Pausa devant un écran affichant le titre du projet" class="project-image" loading="lazy" width="923" height="692"></a>
                    <figcaption>Présentation de Pausa au BootCamp IA/Data de Laval Mayenne Technopole.</figcaption>
                </figure>
                <div class="gallery-duo">
                    <figure class="project-figure">
                        <a href="img/west-data-festival.webp" target="_blank" class="skeleton"><img src="img/west-data-festival.webp" alt="La promotion du bootcamp devant l'entrée du West Data Festival" class="project-image" loading="lazy" width="1600" height="1200"></a>
                        <figcaption>Avec la promotion du bootcamp, au West Data Festival.</figcaption>
                    </figure>
                    <figure class="project-figure">
                        <a href="img/promo-bootcamp.webp" target="_blank" class="skeleton"><img src="img/promo-bootcamp.webp" alt="La promotion du bootcamp réunie dans un escalier" class="project-image" loading="lazy" width="923" height="1153"></a>
                        <figcaption>La promotion du bootcamp.</figcaption>
                    </figure>
                </div>
            </section>

            <section class="project-section">
                <h2 class="block-title"><span class="block-number">04</span> Ce que j'en retiens</h2>
                <div class="block-content">
                    <p>Pausa m'a fait passer de l'autre côté : partir d'un problème réel, le confronter à des personnes concernées avant de construire, puis défendre un produit devant un public. Sur un sujet aussi sensible que la santé mentale, j'ai aussi appris où placer les limites d'une IA : accompagner, alerter, orienter, sans jamais se substituer à un professionnel.</p>
                </div>
                <div class="competences-grid is-grid">
                    <div class="competence-card">
                        <div class="comp-title">Valider un problème</div>
                        <p>Discussions approfondies avec des personnes concernées et échanges sur Reddit et Twitter avant de développer.</p>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Concevoir une IA sur un sujet sensible</div>
                        <p>Positionnement non médical, orientation vers des ressources d'aide, attention portée à la confidentialité des données.</p>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Construire un MVP SaaS</div>
                        <p>Application web avec authentification et données (Supabase), paiement (Stripe) et déploiement (Vercel).</p>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Analyser un marché</div>
                        <p>Étude des concurrents et matrice de positionnement, stratégie B2C d'abord puis B2B.</p>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Définir un modèle économique</div>
                        <p>Freemium : essai, version gratuite et abonnements à plusieurs niveaux.</p>
                    </div>
                    <div class="competence-card">
                        <div class="comp-title">Pitcher un projet</div>
                        <p>Construire un support et un discours clairs, et répondre aux questions d'un public.</p>
                    </div>
                </div>
            </section>

        </div>

<?php include __DIR__ . '/../../inc/related-projects.php'; ?>

    </main>

<?php include __DIR__ . '/../../inc/footer.php'; ?>
