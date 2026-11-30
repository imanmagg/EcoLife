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
