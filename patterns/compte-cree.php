<?php
/**
 * Title: Compte créé
 * Slug: ecolife/compte-cree
 * Categories: ecolife
 * Keywords: compte, confirmation
 * Description: Confirmation après l'inscription. Le prénom est ajouté au titre par assets/js/main.js.
 *
 * @package EcoLife
 */
?>
<!-- wp:group {"metadata":{"name":"Confirmation"},"className":"eco-confirmation","layout":{"type":"constrained"}} -->
<div class="wp-block-group eco-confirmation"><!-- wp:image {"width":"60px","sizeSlug":"full","linkDestination":"none","align":"center","className":"eco-confirmation__icone"} -->
<figure class="wp-block-image aligncenter size-full is-resized eco-confirmation__icone"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/icone-valider.svg' ) ); ?>" alt="" style="width:60px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"textAlign":"center","level":1,"className":"eco-confirmation__titre"} -->
<h1 class="wp-block-heading has-text-align-center eco-confirmation__titre">Ton compte est créé !</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"texte-discret"} -->
<p class="has-text-align-center has-texte-discret-color has-text-color">Mardi, on t'envoie un rappel pour cocher tes défis.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( ecolife_lien( 'ma-semaine' ) ); ?>">Voir ma semaine</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
