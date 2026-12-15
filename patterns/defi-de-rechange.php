<?php
/**
 * Title: Défi de rechange
 * Slug: ecolife/defi-de-rechange
 * Categories: ecolife
 * Keywords: défi, rechange, bloqué
 * Description: La personne dit ce qui la bloque ; le site propose un autre défi du catalogue, avec le même gain si possible. Version simulée, sans IA (le contrat avec l'IA viendra en séance 7).
 *
 * @package EcoLife
 */
?>
<!-- wp:html -->
<p><a class="eco-lien-retour" href="<?php echo esc_url( ecolife_lien( 'ma-semaine' ) ); ?>">Ma semaine</a></p>
<div id="eco-rechange" class="eco-rechange">
	<p class="eco-pastille">Défi de rechange</p>
	<h1 class="eco-rechange__titre">Qu'est-ce qui te bloque ?</h1>
	<p class="eco-sous-titre" id="eco-defi-actuel">Chargement de ton défi…</p>

	<form class="eco-rechange__form" novalidate>
		<fieldset class="eco-question" aria-describedby="erreur-raison">
			<legend class="screen-reader-text">Ce qui te bloque</legend>
			<div class="eco-choix">
				<label class="eco-choix__option"><input type="radio" name="raison" value="pluie" required> <span>Il pleut toute la semaine</span></label>
				<label class="eco-choix__option"><input type="radio" name="raison" value="temps" required> <span>Pas le temps</span></label>
				<label class="eco-choix__option"><input type="radio" name="raison" value="autre" required> <span>Autre raison</span></label>
			</div>
			<p class="eco-erreur" id="erreur-raison"></p>
		</fieldset>
		<p><button type="submit" class="wp-element-button eco-bouton-large">Me proposer un autre défi</button></p>
	</form>

	<section class="eco-rechange__propose" aria-labelledby="titre-propose" hidden>
		<h2 id="titre-propose" class="eco-titre-section">Défi proposé, même gain</h2>
		<div class="eco-rechange__carte"></div>
		<p class="eco-etiquette">⚙ Version simulée : sans IA. Défi choisi dans notre catalogue, dans le même thème quand c'est possible.</p>
		<p class="eco-boutons">
			<button type="button" class="wp-element-button eco-bouton-large" data-action="prendre">Je prends ce défi</button>
			<a class="eco-bouton-secondaire eco-bouton-large" href="<?php echo esc_url( ecolife_lien( 'ma-semaine' ) ); ?>">Garder mon défi</a>
		</p>
	</section>
</div>
<!-- /wp:html -->
