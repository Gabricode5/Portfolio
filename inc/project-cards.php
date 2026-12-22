<?php
/**
 * Grille de cartes projets.
 * Utilise $projets et $base (lib/common.php) ; exclut $currentSlug s'il est défini.
 */
?>
<div class="card-container project-grid<?= isset($currentSlug) ? '' : ' has-featured' ?>">
<?php foreach ($projets as $slug => $projet): ?>
<?php if (isset($currentSlug) && $slug === $currentSlug) continue; ?>
    <a class="project-card" href="<?= $base ?>projets/<?= $slug ?>/index.php">
<?php if (!empty($projet['image'])): ?>
        <div class="card-media skeleton<?= !empty($projet['cadrage']) ? ' is-' . e($projet['cadrage']) : '' ?>">
            <img src="<?= $base ?>projets/<?= $slug ?>/img/<?= e($projet['image']) ?>" alt="" loading="lazy">
        </div>
<?php endif; ?>
        <div class="card-inner">
            <h3><?= e($projet['titre']) ?></h3>
            <span class="card-meta"><?= e($projet['sousTitre']) ?></span>
        </div>
    </a>
<?php endforeach; ?>
</div>
