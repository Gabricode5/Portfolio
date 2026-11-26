<?php
/**
 * Configuration commune, incluse en haut de chaque page.
 *
 * Avant l'include, chaque page définit :
 *   $base       chemin relatif vers la racine du site ('' pour l'accueil, '../../' pour une sous-page)
 * Puis, avant inc/header.php :
 *   $pageTitle  titre de l'onglet
 *   $bodyClass  classes supplémentaires sur <body> (optionnel)
 *   $currentSlug slug de la page courante, exclu des cartes « Autres projets » (optionnel)
 */

ini_set('display_errors', '0');
error_reporting(E_ALL);

$base = $base ?? '';

const SITE_AUTEUR = 'Gabriel Guery';
const LIEN_COMPETENCES = 'https://docs.google.com/spreadsheets/d/1RHcQo03ZScq_BdqxHdEDjWzQ_a-pShRR/edit#gid=356957135';

/** Projets affichés sur l'accueil et dans « Autres projets ». */
$projets = [
    'alternance-pmb' => [
        'titre'      => 'PMB Services',
        'sousTitre'  => 'Alternance BTS SIO',
    ],
    'projets-bts' => [
        'titre'      => 'M2L & Toiles Solidaires',
        'sousTitre'  => 'Projets BTS SIO',
    ],
    'stage-gendarmerie' => [
        'titre'      => 'Gendarmerie de la Sarthe',
        'sousTitre'  => 'Stage 1ère année BTS SIO',
    ],
    'classificateur-images' => [
        'titre'      => "Classificateur d'images IA",
        'sousTitre'  => 'Projet personnel',
    ],
];

/** Veilles technologiques, dans l'ordre de navigation. */
$veilles = [
    'cybersecurite-bancaire' => [
        'titre'      => 'Cybersécurité bancaire',
        'pearltrees' => 'https://www.pearltrees.com/gabrielguery/veille-cyber/id76515565',
    ],
    'agi' => [
        'titre'      => 'Intelligence Artificielle Générale',
        'pearltrees' => 'https://www.pearltrees.com/gabrielguery/artificial-general-inteligence/id87790323',
    ],
    'informatique-quantique' => [
        'titre'      => 'Informatique quantique',
        'pearltrees' => 'https://www.pearltrees.com/gabrielguery/developpement-informatique/id89772443',
    ],
];

/** Échappe une chaîne pour l'affichage HTML. */
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

/** Renvoie le slug de la veille qui suit $slug (boucle sur la liste). */
function veilleSuivante(array $veilles, string $slug): string
{
    $slugs = array_keys($veilles);
    $index = array_search($slug, $slugs, true);
    return $slugs[($index + 1) % count($slugs)];
}
