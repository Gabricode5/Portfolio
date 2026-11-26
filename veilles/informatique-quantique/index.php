<?php
$base = '../../';
require __DIR__ . '/../../lib/common.php';

$currentSlug   = 'informatique-quantique';
$bodyClass     = 'veille-quantum';
$heroTitreHtml = 'Informatique<br>quantique';
$description   = <<<HTML
<p>Cette veille technologique est consacrée à l'<strong>informatique quantique</strong>, une révolution en devenir dans le domaine des technologies de l'information.</p>
<p>Elle explore les avancées scientifiques, les applications potentielles et les défis techniques liés à cette technologie émergente.</p>
<p>Mon objectif est de mieux comprendre les concepts fondamentaux et d'identifier les impacts futurs de l'informatique quantique sur les secteurs clés.</p>
HTML;
$sources = "Pages et forums remontés par Perplexity, notamment des articles scientifiques et des blogs spécialisés en informatique quantique";

include __DIR__ . '/../../inc/veille.php';
