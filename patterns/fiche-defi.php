<?php
/**
 * Title: Fiche défi
 * Slug: ecolife/fiche-defi
 * Categories: ecolife
 * Keywords: défi, fiche, détail
 * Description: Le détail d'un défi (adresse /defi/?d=identifiant), rempli par assets/js/main.js à partir de data/defis.json.
 *
 * @package EcoLife
 */
?>
<!-- wp:html -->
<p><a class="eco-lien-retour" href="<?php echo esc_url( ecolife_lien( 'ma-semaine' ) ); ?>">Ma semaine</a></p>
<article id="eco-fiche" class="eco-fiche">
	<div class="eco-fiche__visuel"></div>
	<div class="eco-fiche__texte">
		<h1 id="eco-fiche-titre" class="eco-fiche__titre">Fiche défi</h1>
		<p class="eco-note">Chargement du défi…</p>
		<noscript><p class="eco-note">Active JavaScript pour voir ce défi, ou consulte <a href="<?php echo esc_url( ecolife_lien( 'tous-les-defis' ) ); ?>">tous les défis</a>.</p></noscript>
	</div>
</article>
<!-- /wp:html -->
