<?php
/**
 * Title: Grille de cartes défis
 * Slug: ecolife/grille-cartes-defis
 * Categories: ecolife
 * Keywords: défis, cartes, grille
 * Description: Les 3 défis (chaque carte est un élément article) de la semaine en cartes « eco-card » dans un Groupe en variante Grille (3 colonnes sur ordinateur, 1 sur mobile).
 *
 * @package EcoLife
 */

$ecolife_defis = array(
	array(
		'icone' => 'icone-goutte.svg',
		'titre' => 'Une douche de 5 minutes',
		'meta'  => 'Eau · Facile · 7 jours',
		'gain'  => '+ 6,40 €',
		'lien'  => ecolife_lien( 'defi', array( 'd' => 'douche' ) ),
		'ancre' => 'defi-douche',
	),
	array(
		'icone' => 'icone-velo.svg',
		'titre' => 'Deux trajets à vélo',
		'meta'  => 'Transport · Moyen · 7 jours',
		'gain'  => '+ 5 €',
		'lien'  => ecolife_lien( 'defi', array( 'd' => 'velo' ) ),
		'ancre' => 'defi-velo',
	),
	array(
		'icone' => 'icone-sac.svg',
		'titre' => 'Un repas sans viande',
		'meta'  => 'Alimentation · Facile · 1 fois',
		'gain'  => '+ 3 €',
		'lien'  => ecolife_lien( 'defi', array( 'd' => 'repas' ) ),
		'ancre' => 'defi-repas',
	),
);
?>
<!-- wp:group {"metadata":{"name":"Grille de cartes défis"},"className":"eco-grille","layout":{"type":"grid","minimumColumnWidth":"20rem"}} -->
<div class="wp-block-group eco-grille">
<?php foreach ( $ecolife_defis as $ecolife_defi ) : ?>
<!-- wp:group {"tagName":"article","metadata":{"name":"Carte défi"},"anchor":"<?php echo esc_attr( $ecolife_defi['ancre'] ); ?>","className":"eco-card","layout":{"type":"default"}} -->
<article id="<?php echo esc_attr( $ecolife_defi['ancre'] ); ?>" class="wp-block-group eco-card"><!-- wp:group {"className":"eco-card__ligne","layout":{"type":"default"}} -->
<div class="wp-block-group eco-card__ligne"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"eco-card__icone"} -->
<figure class="wp-block-image size-full eco-card__icone"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/' . $ecolife_defi['icone'] ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"eco-card__textes","layout":{"type":"default"}} -->
<div class="wp-block-group eco-card__textes"><!-- wp:heading {"level":3,"className":"eco-card__titre"} -->
<h3 class="wp-block-heading eco-card__titre"><a href="<?php echo esc_url( $ecolife_defi['lien'] ); ?>"><?php echo esc_html( $ecolife_defi['titre'] ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"eco-card__meta"} -->
<p class="eco-card__meta"><?php echo esc_html( $ecolife_defi['meta'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"eco-card__badge"} -->
<p class="eco-card__badge"><?php echo esc_html( $ecolife_defi['gain'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
