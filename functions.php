<?php
/**
 * EcoLife — fonctions du thème enfant.
 *
 * Charge les feuilles de style des composants sur le site et dans l'éditeur.
 * Les valeurs (couleurs, polices, tailles, espacements) viennent de theme.json :
 * aucune valeur n'est écrite en dur ici.
 *
 * @package EcoLife
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Liste des feuilles de style du thème (chemin relatif => identifiant).
 *
 * @return array<string, string>
 */
function ecolife_feuilles_de_style() {
	$feuilles = array(
		'ecolife-carte' => 'assets/css/components/card.css',
	);

	// Styles de base (en-tête, pied de page, boutons…) s'ils existent.
	if ( file_exists( get_theme_file_path( 'assets/css/style.css' ) ) ) {
		$feuilles['ecolife-base'] = 'assets/css/style.css';
	}

	// Autres composants « eco-… » ajoutés plus tard (jauge, badge…).
	foreach ( (array) glob( get_stylesheet_directory() . '/assets/css/components/*.css' ) as $fichier ) {
		$nom = basename( $fichier, '.css' );
		if ( 'card' !== $nom ) {
			$feuilles[ 'ecolife-' . $nom ] = 'assets/css/components/' . $nom . '.css';
		}
	}

	return $feuilles;
}

/**
 * Charge les styles sur le site.
 */
function ecolife_charger_styles() {
	foreach ( ecolife_feuilles_de_style() as $identifiant => $chemin ) {
		wp_enqueue_style(
			$identifiant,
			get_theme_file_uri( $chemin ),
			array(),
			filemtime( get_theme_file_path( $chemin ) )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'ecolife_charger_styles' );

/**
 * Charge les mêmes styles dans l'éditeur (Gutenberg) pour tester les composants.
 */
function ecolife_styles_editeur() {
	add_editor_style( array_values( ecolife_feuilles_de_style() ) );
}
add_action( 'after_setup_theme', 'ecolife_styles_editeur' );

/**
 * Catégorie « EcoLife » pour ranger nos compositions (Éditeur › Compositions).
 */
function ecolife_categorie_compositions() {
	register_block_pattern_category(
		'ecolife',
		array( 'label' => __( 'EcoLife', 'ecolife' ) )
	);
}
add_action( 'init', 'ecolife_categorie_compositions' );

/**
 * Charge le script des interactions (assets/js/main.js), en « defer ».
 * L'objet ECO donne au JavaScript les adresses du thème et du site :
 * aucune adresse n'est écrite en dur dans main.js.
 */
function ecolife_charger_scripts() {
	$chemin = 'assets/js/main.js';

	wp_enqueue_script(
		'ecolife-main',
		get_theme_file_uri( $chemin ),
		array(),
		filemtime( get_theme_file_path( $chemin ) ),
		array( 'strategy' => 'defer' )
	);

	wp_add_inline_script(
		'ecolife-main',
		'const ECO = ' . wp_json_encode(
			array(
				'themeUrl' => get_stylesheet_directory_uri(),
				'homeUrl'  => home_url( '/' ),
				'donnees'  => get_theme_file_uri( 'data/defis.json' ),
				'pages'    => array_map( 'ecolife_lien', array_combine( array_keys( ecolife_pages_du_site() ), array_keys( ecolife_pages_du_site() ) ) ),
			)
		) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'ecolife_charger_scripts' );

/**
 * Pages du site, créées automatiquement si elles n'existent pas encore.
 * Chaque page utilise le modèle du même nom (templates/page-{slug}.html).
 * Le client peut ensuite les renommer ou les compléter dans Pages.
 *
 * @return array<string, string> slug => titre
 */
function ecolife_pages_du_site() {
	return array(
		'je-commence'                => 'Je commence',
		'ma-semaine'                 => 'Ma semaine',
		'tous-les-defis'             => 'Tous les défis',
		'mon-bilan'                  => 'Mon bilan',
		'defi'                       => 'Fiche défi',
		'defi-de-rechange'           => 'Défi de rechange',
		'creer-mon-compte'           => 'Créer mon compte',
		'compte-cree'                => 'Compte créé',
		'd-ou-viennent-les-chiffres' => "D'où viennent les chiffres ?",
		'contact'                    => 'Contact',
		'mentions-legales'           => 'Mentions légales · RGPD',
	);
}

/**
 * Crée les pages manquantes (à l'activation du thème, puis une fois par
 * nouvelle version de la liste). N'écrase jamais une page existante.
 */
function ecolife_creer_pages() {
	$version = '2026-12-11';

	if ( get_option( 'ecolife_pages_version' ) === $version ) {
		return;
	}

	foreach ( ecolife_pages_du_site() as $slug => $titre ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}
		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $titre,
				'post_content' => ecolife_contenu_de_depart( $slug ),
			)
		);
	}

	update_option( 'ecolife_pages_version', $version );
}
add_action( 'after_switch_theme', 'ecolife_creer_pages' );

/**
 * Contenu de départ des pages qui n'ont pas de modèle dédié (page.html).
 * Il se modifie ensuite dans l'éditeur, comme n'importe quelle page.
 *
 * @param string $slug Slug de la page.
 * @return string Contenu en blocs Gutenberg.
 */
function ecolife_contenu_de_depart( $slug ) {
	$contenus = array(
		'contact'          => array(
			"EcoLife est un projet d'étudiant·es de l'ISFSC (Projet 2).",
			'Une question, une idée de défi, une erreur dans nos chiffres ? Écris-nous : adresse de contact à compléter par l’équipe.',
		),
		'mentions-legales' => array(
			"EcoLife est un site réalisé dans le cadre d'un projet de cours à l'ISFSC (Bruxelles). Éditeur et hébergement : à compléter par l'équipe.",
			'Tes réponses au diagnostic, tes défis et ton prénom sont gardés uniquement dans ton navigateur (stockage local). Ils ne sont pas envoyés à notre serveur. Pour les effacer, supprime les données du site dans les réglages de ton navigateur.',
			"Nous n'utilisons ni publicité ni outil de suivi.",
		),
	);

	if ( empty( $contenus[ $slug ] ) ) {
		return '';
	}

	$blocs = '';
	foreach ( $contenus[ $slug ] as $paragraphe ) {
		$blocs .= "<!-- wp:paragraph -->\n<p>" . esc_html( $paragraphe ) . "</p>\n<!-- /wp:paragraph -->\n\n";
	}
	return $blocs;
}
add_action( 'admin_init', 'ecolife_creer_pages' );

/**
 * Adresse d'une page du site à partir de son slug, quel que soit le réglage
 * des permaliens (ex. /je-commence/ ou /index.php/je-commence/ sur un
 * serveur sans réécriture d'adresses).
 *
 * @param string $slug       Slug de la page ('' = accueil).
 * @param array  $parametres Paramètres à ajouter (ex. array( 'd' => 'douche' )).
 * @return string
 */
function ecolife_lien( $slug, $parametres = array() ) {
	$page = $slug ? get_page_by_path( $slug ) : null;
	$url  = $page ? get_permalink( $page ) : home_url( $slug ? '/' . $slug . '/' : '/' );
	return $parametres ? add_query_arg( $parametres, $url ) : $url;
}

/**
 * Les liens de navigation écrits « /slug/ » dans les parties de modèle
 * (en-tête, pied de page) pointent vers la vraie adresse de la page.
 *
 * @param string $html  HTML du lien rendu.
 * @param array  $block Bloc core/navigation-link.
 * @return string
 */
function ecolife_liens_de_navigation( $html, $block ) {
	$url = isset( $block['attrs']['url'] ) ? $block['attrs']['url'] : '';
	if ( preg_match( '#^/([a-z0-9-]*)/?$#', $url, $morceaux ) ) {
		$html = str_replace( 'href="' . esc_url( $url ) . '"', 'href="' . esc_url( ecolife_lien( $morceaux[1] ) ) . '"', $html );
	}
	return $html;
}
add_filter( 'render_block_core/navigation-link', 'ecolife_liens_de_navigation', 10, 2 );
