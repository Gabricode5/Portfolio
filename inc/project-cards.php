<?php
/**
 * Grille de cartes projets.
 * Utilise $projets et $base (lib/common.php) ; exclut $currentSlug s'il est défini.
 */
?>
<div class="card-container">
<?php foreach ($projets as $slug => $projet): ?>
<?php if (isset($currentSlug) && $slug === $currentSlug) continue; ?>
    <a class="project-card" href="<?= $base ?>projets/<?= $slug ?>/index.php">
        <div class="card-inner">
            <h3><?= e($projet['titre']) ?></h3>
            <div class="card-hover"><?= e($projet['sousTitre']) ?></div>
        </div>
    </a>
<?php endforeach; ?>
</div>
