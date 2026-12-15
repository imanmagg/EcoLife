<?php
/**
 * Title: D'où viennent les chiffres
 * Slug: ecolife/d-ou-viennent-les-chiffres
 * Categories: ecolife
 * Keywords: sources, méthode, chiffres
 * Description: Les sources des gains affichés et la méthode de calcul. Blocs natifs : le texte se modifie directement dans l'éditeur.
 *
 * @package EcoLife
 */

$ecolife_sources = array(
	array( 'ADEME', "Consommation d'eau et d'énergie d'une douche, impact CO₂ des transports." ),
	array( 'Bruxelles Environnement', "Prix de l'eau et de l'énergie à Bruxelles en 2026." ),
	array( 'Notre méthode', 'Gain = ce que tu fais en moins × prix moyen. On arrondit toujours vers le bas.' ),
);
?>
<!-- wp:paragraph {"className":"eco-sous-titre","textColor":"texte-discret"} -->
<p class="eco-sous-titre has-texte-discret-color has-text-color">Nos gains sont des estimations sérieuses, calculées à partir de sources publiques.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"Sources"},"className":"eco-sources","layout":{"type":"default"}} -->
<div class="wp-block-group eco-sources">
<?php foreach ( $ecolife_sources as $ecolife_source ) : ?>
<!-- wp:group {"className":"eco-source","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group eco-source"><!-- wp:image {"width":"24px","sizeSlug":"full","linkDestination":"none","className":"eco-source__icone"} -->
<figure class="wp-block-image size-full is-resized eco-source__icone"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/icone-info.svg' ) ); ?>" alt="" style="width:24px"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"eco-source__textes","layout":{"type":"default"}} -->
<div class="wp-block-group eco-source__textes"><!-- wp:heading {"className":"eco-source__titre"} -->
<h2 class="wp-block-heading eco-source__titre"><?php echo esc_html( $ecolife_source[0] ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $ecolife_source[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( ecolife_lien( 'ma-semaine' ) ); ?>">Retour à mes défis</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
