<?php
/**
 * Title: Mon bilan
 * Slug: ecolife/mon-bilan
 * Categories: ecolife
 * Keywords: bilan, économies, partager
 * Description: Le total de la semaine, les jauges, le cumul depuis le début, le profil et la fenêtre « Partager mon résultat ». Rempli par assets/js/main.js.
 *
 * @package EcoLife
 */
?>
<!-- wp:html -->
<div id="eco-bilan" class="eco-bilan" aria-live="polite">
	<p class="eco-note">Chargement de ton bilan…</p>
	<noscript><p class="eco-note">Active JavaScript pour voir ton bilan.</p></noscript>
</div>

<dialog id="eco-partage" class="eco-modale" aria-labelledby="eco-partage-titre">
	<div class="eco-modale__haut">
		<h2 id="eco-partage-titre" class="eco-titre-section">Partager mon résultat</h2>
		<button type="button" class="eco-modale__fermer" data-action="fermer"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/icone-fermer.svg' ) ); ?>" alt="Fermer" width="24" height="24"></button>
	</div>
	<p>Montre à tes amis ce que tu as économisé cette semaine, pour ton portefeuille et pour la planète.</p>
	<div class="eco-total eco-total--modale">
		<p class="eco-total__chiffre" data-total>0 €</p>
		<p class="eco-total__texte" data-detail>économisés cette semaine</p>
	</div>
	<p class="eco-boutons">
		<button type="button" class="wp-element-button eco-bouton-large" data-action="copier">Copier le lien</button>
		<button type="button" class="eco-bouton-secondaire eco-bouton-large" data-action="image">Télécharger l'image</button>
	</p>
	<p class="eco-note" data-message aria-live="polite"></p>
</dialog>
<!-- /wp:html -->
