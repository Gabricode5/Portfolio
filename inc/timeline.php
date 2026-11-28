<?php
/**
 * Liste chronologique d'entrées du parcours.
 * Attend $entrees (tableau d'entrées, voir lib/common.php) et $base.
 */
?>
<ol class="timeline">
<?php foreach ($entrees as $entree): ?>
    <li class="timeline-item<?= estEnCours($entree) ? ' is-current' : '' ?>">
        <div class="timeline-date">
            <?= e(formatPeriode($entree)) ?>
<?php if (estEnCours($entree)): ?>
            <span class="timeline-badge">En cours</span>
<?php endif; ?>
        </div>
        <h4 class="timeline-title"><?= e($entree['structure']) ?></h4>
        <p class="timeline-role"><?= e($entree['poste']) ?></p>
<?php if (!empty($entree['detail'])): ?>
        <p class="timeline-detail"><?= e($entree['detail']) ?></p>
<?php endif; ?>
<?php if (!empty($entree['lien'])): ?>
        <a class="timeline-link" href="<?= $base . e($entree['lien']) ?>"><?= e($entree['libelleLien'] ?? 'Voir le détail') ?> →</a>
<?php endif; ?>
    </li>
<?php endforeach; ?>
</ol>
