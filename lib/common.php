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

/**
 * Parcours affiché sur l'accueil (du plus récent au plus ancien).
 * Dates au format Y-m-d ; 'format' => 'annee' n'affiche que les années.
 * 'lien' (optionnel) : page de détail, relative à la racine du site.
 */
$experiences = [
    [
        'debut'   => '2026-09-07',
        'fin'     => '2029-08-28',
        'poste'   => 'Alternant ingénieur IA',
        'structure' => 'Thales',
        'detail'  => "Développement et intégration de l'intelligence artificielle dans les métiers d'ingénierie. Rythme 3 semaines / 3 semaines.",
    ],
    [
        'debut'   => '2025-10-01',
        'fin'     => '2026-08-31',
        'poste'   => 'Alternant développeur en intelligence artificielle',
        'structure' => 'Martin Technologies',
        'detail'  => "Chatbot sur le site web, automatisation de la veille, GMAO enrichie par l'IA.",
    ],
    [
        'debut'   => '2024-07-15',
        'fin'     => '2025-07-31',
        'poste'   => 'Alternant support puis développeur',
        'structure' => 'PMB Services',
        'detail'  => "Assistance technique aux clients, puis conception d'une application web d'IA pour exploiter les bases de connaissances internes.",
        'lien'    => 'projets/alternance-pmb/index.php',
    ],
    [
        'debut'   => '2024-05-21',
        'fin'     => '2024-06-21',
        'poste'   => 'Stagiaire développeur',
        'structure' => 'Gendarmerie de la Sarthe',
        'detail'  => 'Application web de gestion des cartes SIM du groupement (plus de 670 cartes), en remplacement d\'un fichier Excel.',
        'lien'    => 'projets/stage-gendarmerie/index.php',
    ],
];

$formations = [
    [
        'debut'   => '2026-09-01',
        'fin'     => '2029-08-31',
        'format'  => 'annee',
        'poste'   => "Cycle ingénieur, en alternance",
        'structure' => 'ECE Paris',
    ],
    [
        'debut'   => '2025-09-01',
        'fin'     => '2026-08-31',
        'format'  => 'annee',
        'poste'   => 'Bachelor « Développeur en Intelligence Artificielle »',
        'structure' => 'ECE Rennes',
    ],
    [
        'debut'   => '2023-09-01',
        'fin'     => '2025-08-31',
        'format'  => 'annee',
        'poste'   => 'BTS Services Informatiques aux Organisations (SIO)',
        'structure' => 'Lycée André Malraux, Allonnes',
        'lien'    => 'projets/projets-bts/index.php',
        'libelleLien' => 'Projets de BTS',
    ],
];

/**
 * Association : passer à true quand l'association a autorisé
 * l'utilisation de son nom et de son logo (affiche le nom, le site et le dépôt).
 */
const ASSO_NOM_AUTORISE = true;
const ASSO_NOM = 'Collège de la Neurodiversité';

$engagements = [
    [
        'debut'   => '2026-09-01',
        'fin'     => null,
        'poste'   => 'Développeur bénévole',
        'structure' => ASSO_NOM_AUTORISE ? ASSO_NOM : 'Association loi 1901',
        'detail'  => "Conception et développement du site web accessible d'une association qui prépare l'ouverture d'un collège-lycée inclusif.",
        'lien'    => 'projets/college-neurodiversite/index.php',
    ],
];

/**
 * Projets affichés sur l'accueil et dans « Autres projets ».
 * 'image' : vignette de la carte, dans projets/<slug>/img/.
 * 'cadrage' => 'contain' : affiche l'image entière (petites images, schémas larges).
 */
$projets = [
    'tiqia-support-ia' => [
        'titre'      => 'Tiqia, support client IA',
        'sousTitre'  => 'Projet école puis personnel',
        'image'      => 'video-presentation-apercu.jpg',
    ],
    'embedding-lab' => [
        'titre'      => 'Embedding Lab',
        'sousTitre'  => 'Piscine Lab IA',
        'image'      => 'interface-comparaison.webp',
    ],
    'detection-posture-ia' => [
        'titre'      => 'BOB, analyse de posture',
        'sousTitre'  => 'Projet école',
        'image'      => 'squelettes-33-points.webp',
    ],
    'college-neurodiversite' => [
        'titre'      => ASSO_NOM_AUTORISE ? ASSO_NOM : 'Site associatif accessible',
        'sousTitre'  => 'Site web associatif',
        'image'      => 'pedagogie-cartes.webp',
    ],
    'classificateur-images' => [
        'titre'      => "Classificateur d'images IA",
        'sousTitre'  => 'Projet personnel',
        'image'      => 'interface-gradio.png',
    ],
    'alternance-pmb' => [
        'titre'      => 'PMB Services',
        'sousTitre'  => 'Alternance BTS SIO',
        'image'      => 'schema-architecture.png',
    ],
    'stage-gendarmerie' => [
        'titre'      => 'Gendarmerie de la Sarthe',
        'sousTitre'  => 'Stage BTS SIO',
        'image'      => 'schema-sii.png',
    ],
    'projets-bts' => [
        'titre'      => 'M2L & Toiles Solidaires',
        'sousTitre'  => 'Projets BTS SIO',
        'image'      => 'charte-graphique-toiles-solidaires.webp',
        'cadrage'    => 'contain',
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

/** Formate la période d'une entrée du parcours (« Sept. 2026 – août 2029 » ou « 2026 – 2029 »). */
function formatPeriode(array $entree): string
{
    $mois = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];
    $debut = new DateTimeImmutable($entree['debut']);

    if (empty($entree['fin'])) {
        $texteDebut = $mois[(int) $debut->format('n') - 1] . ' ' . $debut->format('Y');
        return mb_strtoupper(mb_substr($texteDebut, 0, 1)) . mb_substr($texteDebut, 1) . " – aujourd'hui";
    }

    $fin = new DateTimeImmutable($entree['fin']);

    if (($entree['format'] ?? '') === 'annee') {
        return $debut->format('Y') . ' – ' . $fin->format('Y');
    }

    $texteDebut = $mois[(int) $debut->format('n') - 1];
    if ($debut->format('Y') !== $fin->format('Y')) {
        $texteDebut .= ' ' . $debut->format('Y');
    }
    $texteFin = $mois[(int) $fin->format('n') - 1] . ' ' . $fin->format('Y');

    return mb_strtoupper(mb_substr($texteDebut, 0, 1)) . mb_substr($texteDebut, 1) . ' – ' . $texteFin;
}

/** Vrai si la date du jour est comprise dans la période de l'entrée. */
function estEnCours(array $entree): bool
{
    $aujourdhui = date('Y-m-d');
    $fin = $entree['fin'] ?? null;
    return $entree['debut'] <= $aujourdhui && ($fin === null || $aujourdhui <= $fin);
}

/** Renvoie le slug de la veille qui suit $slug (boucle sur la liste). */
function veilleSuivante(array $veilles, string $slug): string
{
    $slugs = array_keys($veilles);
    $index = array_search($slug, $slugs, true);
    return $slugs[($index + 1) % count($slugs)];
}
