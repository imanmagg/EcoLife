<?php
/**
 * Title: Accueil — accroche
 * Slug: ecolife/accueil-hero
 * Categories: ecolife
 * Keywords: accueil, héros, accroche
 * Description: Le titre principal (H1), la promesse et le bouton « Commencer », avec l'illustration de la douche.
 *
 * @package EcoLife
 */
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Accroche"},"anchor":"accroche","className":"eco-accroche","layout":{"type":"default"}} -->
<section id="accroche" class="wp-block-group eco-accroche"><!-- wp:columns {"verticalAlignment":"center","className":"eco-hero"} -->
<div class="wp-block-columns are-vertically-aligned-center eco-hero"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Combien tu peux économiser cette semaine ?</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texte-discret"} -->
<p class="has-texte-discret-color has-text-color">4 questions, 3 défis, ton résultat en euros. Sans créer de compte.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( ecolife_lien( 'je-commence' ) ); ?>">Commencer</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"eco-hero__image"} -->
<figure class="wp-block-image size-full eco-hero__image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/illustration-accueil.svg' ) ); ?>" alt="Illustration : dans un parc en ville, une jeune femme remplit sa gourde à une fontaine pendant qu'un jeune homme arrive à vélo"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
