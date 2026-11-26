<?php
$base = '../../';
require __DIR__ . '/../../lib/common.php';

$currentSlug   = 'agi';
$bodyClass     = 'veille-agi';
$heroTitreHtml = 'Intelligence Artificielle Générale<br>AGI';
$description   = <<<HTML
<p>Cette veille technologique est dédiée à l'<strong>Intelligence Artificielle Générale (AGI)</strong>, un domaine en pleine évolution.</p>
<p>Elle suit les avancées technologiques, les défis éthiques et les impacts sociétaux de l'AGI.</p>
<p>Mon objectif est de comprendre son potentiel et son influence sur le futur.</p>
HTML;
$sources = "Pages et forums remontés par Perplexity, notamment des articles scientifiques et des blogs spécialisés en intelligence artificielle";

include __DIR__ . '/../../inc/veille.php';
