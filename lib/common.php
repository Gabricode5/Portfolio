<?php
/**
 * Configuration commune, incluse en haut de chaque page.
 *
 * Avant l'include, chaque page définit :
 *   $base       chemin relatif vers la racine du site ('' pour l'accueil, '../../' pour une sous-page)
 * Puis, avant inc/header.php :
 *   $pageTitle  titre de l'onglet
 *   $pageDescription description de la page pour l'aperçu de partage (optionnel)
 *   $bodyClass  classes supplémentaires sur <body> (optionnel)
 *   $currentSlug slug de la page courante, exclu des cartes « Autres projets » (optionnel)
 */

ini_set('display_errors', '0');
error_reporting(E_ALL);

$base = $base ?? '';

const SITE_AUTEUR = 'Gabriel Guery';
/** Adresse publique du site, sans « / » final : sert aux liens absolus de l'aperçu de partage. */
const SITE_URL = 'https://gabrielguery.com';
/** Description par défaut (moteurs de recherche, aperçu de partage) ; une page peut définir $pageDescription. */
const SITE_DESCRIPTION = "Portfolio de Gabriel Guery, élève ingénieur en intelligence artificielle à l'ECE Paris, en alternance chez Thales LAS : projets RAG, agents, embeddings et vision par ordinateur.";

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
        'structure' => 'Thales LAS, Rungis',
        'detail'  => "Développement et intégration de l'intelligence artificielle dans les métiers d'ingénierie. Rythme 4 semaines en entreprise / 4 semaines en formation.",
    ],
    [
        'debut'   => '2025-10-01',
        'fin'     => '2026-07-31',
        'poste'   => 'Alternant développeur en intelligence artificielle',
        'structure' => 'Martin Technologies',
        'detail'  => "Chatbot RAG souverain pour interroger la base de connaissances de façon sécurisée, automatisation de la veille, GMAO enrichie par l'IA (Python, n8n, React, SQL).",
    ],
    [
        'debut'   => '2024-07-15',
        'fin'     => '2025-07-31',
        'poste'   => 'Technicien support et intégration de solutions IA',
        'structure' => 'PMB Services',
        'detail'  => "Assistance technique aux clients, puis interface conversationnelle (architecture RAG) pour interroger les bases de connaissances internes.",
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
        'poste'   => "Cycle ingénieur Cybersécurité, Data et IA, en alternance",
        'structure' => 'ECE Paris',
        'detail'  => "Membre de l'Intelligence Lab, le laboratoire d'IA générative de l'école.",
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
        'poste'   => 'BTS SIO, option Solutions logicielles et applications métiers',
        'structure' => 'Lycée André Malraux, Allonnes',
    ],
    [
        'debut'   => '2021-09-01',
        'fin'     => '2023-08-31',
        'format'  => 'annee',
        'poste'   => 'Bac technologique STI2D',
        'structure' => 'Lycée Le Mans Sud',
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
 * 'cadrage' => 'contain' : affiche l'image entière (petites images, schémas larges) ;
 *            'logo' : logo centré sur fond blanc, avec de la marge ;
 *            'logo-sombre' : idem sur fond sombre (logo clair).
 */
$projets = [
    'tiqia-support-ia' => [
        'titre'      => 'Tiqia, support client IA',
        'sousTitre'  => 'Projet école puis personnel',
        'image'      => 'logo-tiqia-blanc.webp',
        'cadrage'    => 'logo-sombre',
    ],
    'embedding-lab' => [
        'titre'      => 'Embedding Lab',
        'sousTitre'  => 'Piscine Lab IA',
        'image'      => 'illustration-embedding-lab.webp',
    ],
    'detection-posture-ia' => [
        'titre'      => 'BOB, analyse de posture',
        'sousTitre'  => 'Projet école',
        'image'      => 'illustration-bob.webp',
    ],
    'pausa' => [
        'titre'      => 'Pausa, compagnon émotionnel',
        'sousTitre'  => 'Projet entrepreneurial',
        'image'      => 'vignette-pausa.webp',
    ],
    'college-neurodiversite' => [
        'titre'      => ASSO_NOM_AUTORISE ? ASSO_NOM : 'Site associatif accessible',
        'sousTitre'  => 'Site web associatif',
        'image'      => 'logo-neurohub.webp',
        'cadrage'    => 'logo',
    ],
    'alternance-pmb' => [
        'titre'      => 'PMB Services',
        'sousTitre'  => 'Alternance BTS SIO',
        'image'      => 'logo-pmb.webp',
        'cadrage'    => 'logo',
    ],
    'stage-gendarmerie' => [
        'titre'      => 'Gendarmerie de la Sarthe',
        'sousTitre'  => 'Stage BTS SIO',
        'image'      => 'logo-gendarmerie.webp',
        'cadrage'    => 'logo',
    ],
];


/**
 * Adresse d'un fichier du site suivie d'une empreinte de son contenu (style.css?v=3f9a2c1b).
 * Quand le fichier change, l'adresse change : les navigateurs ne réutilisent pas l'ancienne copie en cache.
 */
function fichierVersionne(string $base, string $chemin): string
{
    $fichier = __DIR__ . '/../' . $chemin;
    $empreinte = is_file($fichier) ? substr(md5_file($fichier), 0, 8) : '';
    return $base . $chemin . ($empreinte !== '' ? '?v=' . $empreinte : '');
}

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

