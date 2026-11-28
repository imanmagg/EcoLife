<?php
/**
 * Title: Logo EcoLife
 * Slug: ecolife/logo
 * Categories: ecolife
 * Inserter: no
 * Description: Logo cliquable qui ramène à l'accueil (utilisé dans l'en-tête).
 *
 * @package EcoLife
 */
?>
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"eco-logo"} -->
<figure class="wp-block-image size-full eco-logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-ecolife.svg' ) ); ?>" alt="EcoLife, retour à l'accueil"/></a></figure>
<!-- /wp:image -->
