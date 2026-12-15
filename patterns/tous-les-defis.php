<?php
/**
 * Title: Tous les défis — filtres et catalogue
 * Slug: ecolife/tous-les-defis
 * Categories: ecolife
 * Keywords: défis, catalogue, filtres
 * Description: Le catalogue des défis (data/defis.json) avec des filtres par thème et par difficulté.
 *
 * @package EcoLife
 */
?>
<!-- wp:paragraph {"className":"eco-sous-titre","textColor":"texte-discret"} -->
<p class="eco-sous-titre has-texte-discret-color has-text-color">Remplace un défi qui ne te parle pas par un autre du même thème.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="eco-filtres" role="group" aria-label="Filtrer les défis" hidden>
	<button type="button" class="eco-filtre" data-filtre="tous" aria-pressed="true">Tous</button>
	<button type="button" class="eco-filtre" data-filtre="eau" aria-pressed="false">Eau</button>
	<button type="button" class="eco-filtre" data-filtre="transport" aria-pressed="false">Transport</button>
	<button type="button" class="eco-filtre" data-filtre="dechets" aria-pressed="false">Déchets</button>
	<button type="button" class="eco-filtre" data-filtre="alimentation" aria-pressed="false">Alimentation</button>
	<button type="button" class="eco-filtre" data-filtre="facile" aria-pressed="false">Facile</button>
</div>
<p class="eco-compteur screen-reader-text" aria-live="polite"></p>
<div id="eco-catalogue" class="eco-grille eco-grille--3">
	<p class="eco-note">Chargement des défis…</p>
	<noscript><p class="eco-note">Active JavaScript pour voir la liste des défis.</p></noscript>
</div>
<!-- /wp:html -->
