<?php
/**
 * Title: Accueil — les défis du moment
 * Slug: ecolife/accueil-defis
 * Categories: ecolife
 * Keywords: accueil, défis, cartes
 * Description: Titre de section (H2) suivi de la grille de cartes défis.
 *
 * @package EcoLife
 */
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Les défis du moment"},"anchor":"defis-du-moment","className":"eco-section eco-defis-du-moment","layout":{"type":"default"}} -->
<section id="defis-du-moment" class="wp-block-group eco-section eco-defis-du-moment"><!-- wp:heading -->
<h2 class="wp-block-heading">Les défis du moment</h2>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"ecolife/grille-cartes-defis"} /-->

<!-- wp:paragraph {"className":"eco-lien-fleche"} -->
<p class="eco-lien-fleche"><a href="<?php echo esc_url( ecolife_lien( 'tous-les-defis' ) ); ?>">Voir tous les défis</a></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->
