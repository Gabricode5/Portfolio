<?php
/**
 * Gabarit d'une page de veille.
 *
 * Variables attendues (définies par la page avant l'include) :
 *   $currentSlug     clé de la veille dans $veilles (lib/common.php)
 *   $bodyClass       thème de couleur : veille-cyber | veille-agi | veille-quantum
 *   $heroTitreHtml   titre affiché (HTML autorisé, ex. <br>)
 *   $description     paragraphes d'introduction (HTML autorisé)
 *   $sources         texte de la carte « Sources d'information »
 */
$veille = $veilles[$currentSlug];
$suivante = veilleSuivante($veilles, $currentSlug);
$pageTitle = 'Veille ' . $veille['titre'] . ' | ' . SITE_AUTEUR;

include __DIR__ . '/header.php';
?>

    <main class="container project-page">
        <section class="hero-section">
            <div class="hero-content">
                <h1 class="visually-hidden">Veille technologique - <?= e($veille['titre']) ?></h1>
                <h2 class="hero-title"><?= $heroTitreHtml ?></h2>
                <div class="social-links">
                    <a href="<?= e($veille['pearltrees']) ?>" target="_blank" rel="noopener">Pearltrees</a>
                    <a href="../<?= $suivante ?>/index.php"><?= e($veilles[$suivante]['titre']) ?></a>
                    <a href="<?= $base ?>index.php#veilles">Accueil</a>
                </div>
            </div>
            <div class="hero-description">
                <?= $description ?>
            </div>
        </section>

        <section id="methodologie" class="skills-section reveal">
            <h2 class="section-title">Ma méthodologie</h2>
            <div class="skills-grid">
                <div class="skills-category">
                    <h3>Outils de veille</h3>
                    <ul>
                        <li>Pearltrees (organisation)</li>
                        <li>Feedly (agrégateur RSS)</li>
                        <li>Perplexity (recherche approfondie sur le web)</li>
                    </ul>
                </div>
                <div class="skills-category">
                    <h3>Sources d'information</h3>
                    <ul>
                        <li><?= e($sources) ?></li>
                    </ul>
                </div>
                <div class="skills-category">
                    <h3>Fréquence d'analyse</h3>
                    <ul>
                        <li>Suivi hebdomadaire (chaque week-end)</li>
                    </ul>
                </div>
            </div>
            <div class="comp-link">
                <a href="<?= e($veille['pearltrees']) ?>" target="_blank" rel="noopener">Accéder à ma collection Pearltrees</a>
            </div>
        </section>
    </main>

<?php include __DIR__ . '/footer.php'; ?>
