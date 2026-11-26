<?php
$base = '../../';
require __DIR__ . '/../../lib/common.php';

$currentSlug   = 'cybersecurite-bancaire';
$bodyClass     = 'veille-cyber';
$heroTitreHtml = 'Cybersécurité dans le domaine<br>bancaire';
$description   = <<<HTML
<p>Cette veille technologique explore les <strong>risques de fraude bancaire</strong>, un domaine en constante évolution. Elle aborde des menaces comme le phishing, le skimming et les malwares bancaires.</p>
<p>Mon objectif est de m'informer sur les méthodes de détection et de prévention de ces menaces, en lien avec mon intérêt pour la cybersécurité.</p>
HTML;
$sources = "Pages et forums remontés par Perplexity, notamment l'ANSSI, la CNIL et des forums spécialisés en cybersécurité";

include __DIR__ . '/../../inc/veille.php';
