<?php
/**
 * Title: Ma semaine — défis et économies
 * Slug: ecolife/ma-semaine
 * Categories: ecolife
 * Keywords: semaine, jauges, défis
 * Description: Contenu de la page Ma semaine : bandeau de réussite, les 3 défis (grille de cartes) et les jauges d'économies.
 *
 * @package EcoLife
 */
?>
<!-- wp:paragraph {"className":"eco-sous-titre","textColor":"texte-discret"} -->
<p class="eco-sous-titre has-texte-discret-color has-text-color">Jour 3 sur 7 · Objectif : 14,40 €</p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"Bandeau de réussite"},"className":"eco-bandeau","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group eco-bandeau"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"eco-bandeau__icone"} -->
<figure class="wp-block-image size-full eco-bandeau__icone"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/icone-medaille.svg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:paragraph -->
<p><strong>Bravo Adam, défi douche réussi : +6,40 € !</strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"className":"eco-colonnes"} -->
<div class="wp-block-columns eco-colonnes"><!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:heading -->
<h2 class="wp-block-heading">Tes 3 défis</h2>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"ecolife/grille-cartes-defis"} /-->

<!-- wp:paragraph {"className":"eco-lien-fleche"} -->
<p class="eco-lien-fleche"><a href="<?php echo esc_url( home_url( '/defi-de-rechange/' ) ); ?>">Bloqué sur un défi ? On t'en propose un autre</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:heading -->
<h2 class="wp-block-heading">Tes économies</h2>
<!-- /wp:heading -->

<!-- wp:html -->
<div class="eco-jauges">
	<div class="eco-jauge">
		<p class="eco-jauge__ligne"><span>Économisé</span> <strong>6,40 € / 14,40 €</strong></p>
		<progress class="eco-jauge__barre" max="100" value="45" aria-label="Économisé : 6,40 € sur 14,40 €">45 %</progress>
	</div>
	<div class="eco-jauge">
		<p class="eco-jauge__ligne"><span>Eau</span> <strong>−1 200 L / 1 200 L</strong></p>
		<progress class="eco-jauge__barre" max="100" value="100" aria-label="Eau économisée : 1 200 litres sur 1 200">100 %</progress>
	</div>
	<div class="eco-jauge">
		<p class="eco-jauge__ligne"><span>CO₂</span> <strong>0,4 kg / 2,1 kg</strong></p>
		<progress class="eco-jauge__barre" max="100" value="20" aria-label="CO₂ évité : 0,4 kg sur 2,1 kg">20 %</progress>
	</div>
</div>
<!-- /wp:html --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
