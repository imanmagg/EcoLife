<?php
/**
 * Title: Créer mon compte
 * Slug: ecolife/creer-mon-compte
 * Categories: ecolife
 * Keywords: compte, inscription, formulaire
 * Description: Formulaire d'inscription (prénom, e-mail, mot de passe) avec validation HTML puis JavaScript. Prototype : aucun compte n'est créé sur le serveur et le mot de passe n'est jamais enregistré.
 *
 * @package EcoLife
 */
?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Garde ta semaine</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texte-discret"} -->
<p class="has-texte-discret-color has-text-color">Crée ton compte en 30 secondes pour retrouver tes défis sur tous tes appareils.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<form id="eco-compte" class="eco-formulaire" action="<?php echo esc_url( ecolife_lien( 'compte-cree' ) ); ?>" method="post" novalidate>
	<p class="eco-champ">
		<label for="prenom">Prénom</label>
		<input type="text" id="prenom" name="prenom" autocomplete="given-name" required maxlength="40" aria-describedby="aide-prenom erreur-prenom">
		<span class="eco-champ__aide" id="aide-prenom">Pour te saluer dans le rappel du mardi.</span>
		<span class="eco-erreur" id="erreur-prenom"></span>
	</p>
	<p class="eco-champ">
		<label for="email">E-mail</label>
		<input type="email" id="email" name="email" autocomplete="email" required aria-describedby="aide-email erreur-email">
		<span class="eco-champ__aide" id="aide-email">Il nous sert juste à t'envoyer le rappel du mardi.</span>
		<span class="eco-erreur" id="erreur-email"></span>
	</p>
	<p class="eco-champ">
		<label for="mot-de-passe">Mot de passe</label>
		<input type="password" id="mot-de-passe" name="mot_de_passe" autocomplete="new-password" required minlength="8" aria-describedby="aide-mdp erreur-mdp">
		<span class="eco-champ__aide" id="aide-mdp">8 caractères minimum.</span>
		<span class="eco-erreur" id="erreur-mdp"></span>
	</p>
	<p class="eco-boutons eco-boutons--colonne">
		<button type="submit" class="wp-element-button eco-bouton-large" disabled>Créer mon compte</button>
		<a class="eco-bouton-secondaire eco-bouton-large" href="<?php echo esc_url( ecolife_lien( 'ma-semaine' ) ); ?>">Plus tard</a>
	</p>
	<p class="eco-note">Version de démonstration : aucun compte n'est encore créé sur le serveur. Seul ton prénom est gardé, dans ton navigateur.</p>
</form>
<!-- /wp:html -->
