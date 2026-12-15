<?php
/**
 * Title: Je commence — diagnostic en 4 questions
 * Slug: ecolife/diagnostic
 * Categories: ecolife
 * Keywords: diagnostic, questions, formulaire
 * Description: Les 4 questions du diagnostic (transport, eau, déchets, alimentation). Avec JavaScript, une question par écran et une barre de progression ; sans JavaScript, les 4 questions s'affichent à la suite.
 *
 * @package EcoLife
 */

$ecolife_questions = array(
	array(
		'nom'      => 'voiture',
		'theme'    => 'Transport',
		'question' => 'Combien de fois par semaine prends-tu la voiture ?',
		'choix'    => array(
			'jamais'  => 'Jamais',
			'parfois' => '1 à 3 fois',
			'souvent' => 'Presque tous les jours',
		),
	),
	array(
		'nom'      => 'douche',
		'theme'    => 'Eau',
		'question' => 'Combien de temps dure ta douche ?',
		'choix'    => array(
			'jamais'  => 'Moins de 5 min',
			'parfois' => '5 à 10 min',
			'souvent' => 'Plus de 10 min',
		),
	),
	array(
		'nom'      => 'bouteilles',
		'theme'    => 'Déchets',
		'question' => "Achètes-tu des bouteilles d'eau en plastique ?",
		'choix'    => array(
			'jamais'  => 'Jamais',
			'parfois' => 'De temps en temps',
			'souvent' => 'Toutes les semaines',
		),
	),
	array(
		'nom'      => 'livraison',
		'theme'    => 'Alimentation',
		'question' => 'Combien de fois par semaine te fais-tu livrer ou achètes-tu un plat à emporter ?',
		'choix'    => array(
			'jamais'  => 'Jamais',
			'parfois' => '1 à 2 fois',
			'souvent' => '3 fois ou plus',
		),
	),
);
$ecolife_total = count( $ecolife_questions );
?>
<!-- wp:heading {"level":1,"className":"screen-reader-text"} -->
<h1 class="wp-block-heading screen-reader-text">Je commence : ton diagnostic en 4 questions</h1>
<!-- /wp:heading -->

<!-- wp:html -->
<form id="eco-diagnostic" class="eco-diagnostic" action="<?php echo esc_url( ecolife_lien( 'ma-semaine' ) ); ?>" method="get" novalidate>
	<button type="button" class="eco-lien-retour" data-action="precedent" hidden>Question précédente</button>

	<div class="eco-progression" hidden>
		<div class="eco-progression__segments" aria-hidden="true">
			<?php for ( $ecolife_i = 0; $ecolife_i < $ecolife_total; $ecolife_i++ ) : ?>
			<span class="eco-progression__segment"></span>
			<?php endfor; ?>
		</div>
	</div>

	<?php foreach ( $ecolife_questions as $ecolife_index => $ecolife_q ) : ?>
	<fieldset class="eco-question" data-theme="<?php echo esc_attr( $ecolife_q['theme'] ); ?>" aria-describedby="erreur-<?php echo esc_attr( $ecolife_q['nom'] ); ?>">
		<legend class="eco-question__titre"><span class="eco-question__numero">Question <?php echo (int) $ecolife_index + 1; ?> sur <?php echo (int) $ecolife_total; ?> · <?php echo esc_html( $ecolife_q['theme'] ); ?> : </span><?php echo esc_html( $ecolife_q['question'] ); ?></legend>
		<div class="eco-choix">
			<?php foreach ( $ecolife_q['choix'] as $ecolife_valeur => $ecolife_libelle ) : ?>
			<label class="eco-choix__option"><input type="radio" name="<?php echo esc_attr( $ecolife_q['nom'] ); ?>" value="<?php echo esc_attr( $ecolife_valeur ); ?>" required> <span><?php echo esc_html( $ecolife_libelle ); ?></span></label>
			<?php endforeach; ?>
		</div>
		<p class="eco-erreur" id="erreur-<?php echo esc_attr( $ecolife_q['nom'] ); ?>"></p>
	</fieldset>
	<?php endforeach; ?>

	<p class="eco-diagnostic__actions">
		<button type="button" class="wp-element-button eco-bouton-large" data-action="suivant" hidden>Suivant</button>
		<button type="submit" class="wp-element-button eco-bouton-large">Voir mes 3 défis</button>
	</p>
</form>

<div class="eco-chargement" id="eco-chargement" hidden>
	<img class="eco-chargement__icone" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/icone-ia.svg' ) ); ?>" alt="" width="48" height="48">
	<h2 class="eco-chargement__titre" tabindex="-1">On prépare tes 3 défis…</h2>
	<p>On calcule ce que tu peux économiser avec tes réponses.</p>
	<div class="eco-jauge">
		<p class="eco-jauge__ligne"><span>Calcul en cours</span> <strong>2 s</strong></p>
		<progress class="eco-jauge__barre eco-chargement__barre" max="100" aria-label="Calcul en cours"></progress>
	</div>
</div>

<noscript><p class="eco-note">Pour garder tes réponses et voir tes défis, active JavaScript dans ton navigateur.</p></noscript>
<!-- /wp:html -->
