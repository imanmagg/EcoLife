/* ==========================================================================
   EcoLife — interactions du site (chargé en « defer » par functions.php)

   Organisation : un module par page. Chaque module vérifie d'abord que son
   élément existe dans la page (sinon il ne fait rien).

   Données
   - Les défis viennent de data/defis.json (adresse fournie par l'objet ECO).
   - La semaine de la personne est gardée dans son navigateur (localStorage) :
     rien n'est envoyé à un serveur. Aucune adresse e-mail ni aucun mot de
     passe n'est enregistré.

   Règle du choix des 3 défis (diagnostic)
   - Version sans IA : la règle du plan B de la feuille 1 (cours Déploiement
     IA), dans la fonction choisirDefis(). L'IA (séance 7) choisira parmi les
     mêmes fiches ; cette règle restera le plan B si elle ne répond pas.
   ========================================================================== */

(() => {
	'use strict';

	// ECO est écrit par functions.php (wp_add_inline_script) juste avant ce fichier.
	const CONFIG = typeof ECO !== 'undefined' ? ECO : {
		homeUrl: window.location.origin + '/',
		themeUrl: window.location.origin + '/wp-content/themes/ecolife',
		donnees: window.location.origin + '/wp-content/themes/ecolife/data/defis.json',
	};
	const CLES = { semaine: 'ecolife-semaine', historique: 'ecolife-historique', profil: 'ecolife-profil', message: 'ecolife-message' };
	const NB_DEFIS = 3;
	const DUREE_CALCUL = 2000; // ms : l'écran « On prépare tes 3 défis… »

	/* ------------------------------------------------------------------ */
	/* Outils                                                               */
	/* ------------------------------------------------------------------ */

	// Adresse d'une page : « /slug/?param=valeur » devient la vraie adresse de
	// la page (CONFIG.pages, écrit par PHP), quel que soit le réglage des permaliens.
	function adresse(chemin) {
		const [route, requete] = chemin.split('?');
		const slug = route.replace(/^\/|\/$/g, '');
		const url = new URL((CONFIG.pages && CONFIG.pages[slug]) || slug + (slug ? '/' : ''), CONFIG.homeUrl);
		new URLSearchParams(requete || '').forEach((valeur, nom) => url.searchParams.set(nom, valeur));
		return url.href;
	}
	const image = (fichier) => CONFIG.themeUrl + '/assets/img/' + fichier;

	// Stockage dans le navigateur : peut être indisponible (navigation privée…).
	function lire(cle, defaut, session) {
		try {
			const brut = (session ? sessionStorage : localStorage).getItem(cle);
			return brut ? JSON.parse(brut) : defaut;
		} catch (e) {
			return defaut;
		}
	}
	function ecrire(cle, valeur, session) {
		try {
			(session ? sessionStorage : localStorage).setItem(cle, JSON.stringify(valeur));
		} catch (e) { /* stockage indisponible : la page reste utilisable */ }
	}
	function effacer(cle, session) {
		try {
			(session ? sessionStorage : localStorage).removeItem(cle);
		} catch (e) { /* idem */ }
	}

	// Crée un élément sans innerHTML : le texte passe toujours par textContent.
	function el(balise, attributs, ...enfants) {
		const noeud = document.createElement(balise);
		Object.entries(attributs || {}).forEach(([nom, valeur]) => {
			if (valeur === null || valeur === undefined || valeur === false) return;
			if (nom === 'texte') noeud.textContent = valeur;
			else if (nom === 'classe') noeud.className = valeur;
			else noeud.setAttribute(nom, valeur === true ? '' : valeur);
		});
		enfants.flat().forEach((enfant) => {
			if (enfant === null || enfant === undefined || enfant === false) return;
			noeud.append(typeof enfant === 'string' ? document.createTextNode(enfant) : enfant);
		});
		return noeud;
	}

	const euros = (n) => n.toLocaleString('fr-BE', { minimumFractionDigits: Number.isInteger(n) ? 0 : 2, maximumFractionDigits: 2 }) + ' €';
	const litres = (n) => n.toLocaleString('fr-BE') + ' L';
	const kilos = (n) => n.toLocaleString('fr-BE', { maximumFractionDigits: 1 }) + ' kg';
	// Gain affiché d'un défi : « + 6,40 € », ou « Gain à calculer » si la fiche n'a pas encore de chiffre.
	const gain = (defi) => (typeof defi.gain_euros === 'number' ? '+ ' + euros(defi.gain_euros) : 'Gain à calculer');
	const somme = (liste, champ) => liste.reduce((total, d) => total + (Number(d[champ]) || 0), 0);
	const aujourdhui = () => new Date().toISOString().slice(0, 10);
	const minuscule = (texte) => texte.charAt(0).toLowerCase() + texte.slice(1);

	function parametre(nom) {
		return new URLSearchParams(window.location.search).get(nom);
	}

	// Message affiché une seule fois sur la page suivante (bandeau).
	const poserMessage = (texte) => ecrire(CLES.message, texte, true);
	function prendreMessage() {
		const texte = lire(CLES.message, '', true);
		effacer(CLES.message, true);
		return texte;
	}

	/* ------------------------------------------------------------------ */
	/* Données : catalogue des défis et semaine en cours                    */
	/* ------------------------------------------------------------------ */

	let catalogue = null;
	function chargerDefis() {
		if (!catalogue) {
			catalogue = fetch(CONFIG.donnees)
				.then((reponse) => {
					if (!reponse.ok) throw new Error('HTTP ' + reponse.status);
					return reponse.json();
				})
				.then((donnees) => {
					if (!Array.isArray(donnees.defis)) throw new Error('Format inattendu');
					donnees.defis = donnees.defis.filter((d) => d.actif !== false);
					return donnees;
				})
				.catch((erreur) => {
					catalogue = null; // permet de réessayer
					throw erreur;
				});
		}
		return catalogue;
	}

	const lireSemaine = () => lire(CLES.semaine, null);
	const lireProfil = () => lire(CLES.profil, null);
	const enregistrerSemaine = (semaine) => ecrire(CLES.semaine, semaine);

	// Les défis de la semaine, dans l'ordre, sans ceux retirés du catalogue.
	function defisDeLaSemaine(semaine, donnees) {
		return semaine.defis.map((id) => donnees.defis.find((d) => d.id === id)).filter(Boolean);
	}

	// Range la semaine terminée dans l'historique (pour « Depuis le début »).
	function archiverSemaine(semaine, donnees) {
		const reussis = defisDeLaSemaine(semaine, donnees).filter((d) => semaine.reussis.includes(d.id));
		const historique = lire(CLES.historique, []);
		historique.push({ debut: semaine.debut, total: somme(reussis, 'gain_euros') });
		ecrire(CLES.historique, historique);
	}

	function jourDeLaSemaine(semaine) {
		const ecart = Math.floor((new Date(aujourdhui()) - new Date(semaine.debut)) / 86400000);
		return Math.min(Math.max(ecart + 1, 1), 7);
	}

	/* ------------------------------------------------------------------ */
	/* Composants générés                                                   */
	/* ------------------------------------------------------------------ */

	// Carte « eco-card » (mêmes classes que la composition Gutenberg).
	function carteDefi(defi, donnees, options = {}) {
		const reussi = Boolean(options.reussi);
		const titre = el('h' + (options.niveau || 3), { classe: 'eco-card__titre' },
			el('a', { href: adresse('/defi/?d=' + encodeURIComponent(defi.id)), texte: defi.titre }));
		const meta = [donnees.themes[defi.theme] || defi.theme, defi.niveau];
		if (options.duree !== false) meta.push(defi.duree);

		return el('article', { classe: 'eco-card' + (reussi ? ' eco-card--reussi' : ''), 'data-theme': defi.theme },
			el('div', { classe: 'eco-card__ligne' },
				el('figure', { classe: 'eco-card__icone' }, el('img', { src: image(defi.icone), alt: '', width: 24, height: 24 })),
				el('div', { classe: 'eco-card__textes' }, titre, el('p', { classe: 'eco-card__meta', texte: meta.filter(Boolean).join(' · ') })),
				el('p', { classe: 'eco-card__badge', texte: reussi ? 'Réussi' : gain(defi) })),
			defi.precaution && options.precaution !== false ? avertissement(defi.precaution, true) : null,
			options.action || null);
	}

	// Avertissement fixe, écrit par le site à partir du champ « precaution »
	// de la fiche (jamais par l'IA).
	function avertissement(texte, court) {
		return el('p', { classe: 'eco-precaution' + (court ? ' eco-precaution--court' : '') },
			el('strong', { texte: '⚠ Précaution : ' }), texte);
	}

	// Les 3 jauges : économisé, eau, CO₂ (progress natif + aria-label).
	function jauges(defis, reussis) {
		const faits = defis.filter((d) => reussis.includes(d.id));
		const mesures = [
			['Économisé', somme(faits, 'gain_euros'), somme(defis, 'gain_euros'), euros, 'économisés'],
			['Eau', somme(faits, 'eau_litres'), somme(defis, 'eau_litres'), litres, "d'eau économisée"],
			['CO₂', somme(faits, 'co2_kg'), somme(defis, 'co2_kg'), kilos, 'de CO₂ évité'],
		];
		return el('div', { classe: 'eco-jauges' }, mesures.map(([nom, fait, objectif, format, suite]) => {
			const pourcent = objectif > 0 ? Math.round((fait / objectif) * 100) : 0;
			return el('div', { classe: 'eco-jauge' },
				el('p', { classe: 'eco-jauge__ligne' }, el('span', { texte: nom }), ' ', el('strong', { texte: format(fait) + ' / ' + format(objectif) })),
				el('progress', { classe: 'eco-jauge__barre', max: 100, value: pourcent, 'aria-label': nom + ' : ' + format(fait) + ' ' + suite + ' sur ' + format(objectif) }, pourcent + ' %'));
		}));
	}

	function bandeau(texte) {
		return el('div', { classe: 'eco-bandeau', role: 'status', tabindex: -1 },
			el('figure', { classe: 'eco-bandeau__icone' }, el('img', { src: image('icone-medaille.svg'), alt: '', width: 24, height: 24 })),
			el('p', {}, el('strong', { texte })));
	}

	function etatVide(titre, texte, lien, libelle) {
		return el('div', { classe: 'eco-etat-vide' },
			el('span', { classe: 'eco-etat-vide__icone' }, el('img', { src: image('icone-feuille.svg'), alt: '', width: 24, height: 24 })),
			el('h2', { classe: 'eco-titre-section', texte: titre }),
			el('p', { texte }),
			el('a', { classe: 'wp-element-button eco-bouton-large', href: adresse(lien), texte: libelle }));
	}

	function erreurChargement(zone, relancer) {
		const bouton = el('button', { type: 'button', classe: 'eco-lien-simple', texte: 'Réessayer' });
		bouton.addEventListener('click', relancer);
		zone.replaceChildren(el('p', { classe: 'eco-alerte', role: 'alert' },
			'Impossible de charger les défis. Vérifie ta connexion, puis ', bouton, '.'));
	}

	/* ------------------------------------------------------------------ */
	/* Menu : page en cours                                                 */
	/* ------------------------------------------------------------------ */

	function marquerPageEnCours() {
		const parents = { defi: 'ma-semaine', 'defi-de-rechange': 'ma-semaine', 'creer-mon-compte': 'mon-bilan', 'compte-cree': 'mon-bilan' };
		const chemin = window.location.pathname;
		const slug = Object.keys(CONFIG.pages || {}).find((s) => new URL(CONFIG.pages[s]).pathname === chemin);
		const cible = slug && parents[slug] ? new URL(adresse('/' + parents[slug] + '/')).pathname : chemin;
		document.querySelectorAll('.eco-navigation a').forEach((lien) => {
			if (new URL(lien.href).pathname === cible) lien.setAttribute('aria-current', 'page');
		});
	}

	/* ------------------------------------------------------------------ */
	/* Je commence : le diagnostic, une question par écran                  */
	/* ------------------------------------------------------------------ */

	// Règle du plan B (feuille 1) : un défi par thème où l'habitude est la plus
	// forte (« souvent », puis « parfois »), dans l'ordre des questions ; s'il en
	// manque, un 2e défi de ces thèmes, puis des défis « Facile » des autres
	// thèmes, jusqu'à 3. Les fiches sans gain calculé passent en dernier.
	const THEME_DE_LA_QUESTION = { voiture: 'transport', douche: 'eau', bouteilles: 'dechets', livraison: 'alimentation' };
	const POIDS = { souvent: 2, parfois: 1, jamais: 0 };

	function choisirDefis(reponses, donnees) {
		const avecGain = (d) => (typeof d.gain_euros === 'number' ? 0 : 1);
		const fiches = donnees.defis.slice().sort((a, b) => avecGain(a) - avecGain(b));
		const themes = Object.keys(THEME_DE_LA_QUESTION)
			.map((question, ordre) => ({ theme: THEME_DE_LA_QUESTION[question], poids: POIDS[reponses[question]] || 0, ordre }))
			.filter((t) => t.poids > 0)
			.sort((a, b) => b.poids - a.poids || a.ordre - b.ordre)
			.map((t) => t.theme);
		const choisis = [];
		const prendre = (filtre) => {
			const defi = fiches.find((d) => !choisis.includes(d.id) && filtre(d));
			if (defi && choisis.length < NB_DEFIS) choisis.push(defi.id);
		};
		themes.forEach((theme) => prendre((d) => d.theme === theme));
		themes.forEach((theme) => prendre((d) => d.theme === theme));
		while (choisis.length < NB_DEFIS && fiches.some((d) => !choisis.includes(d.id))) {
			const avant = choisis.length;
			prendre((d) => d.niveau === 'Facile' && !themes.includes(d.theme));
			if (choisis.length === avant) prendre(() => true);
		}
		return choisis;
	}

	function diagnostic() {
		const form = document.getElementById('eco-diagnostic');
		if (!form) return;

		const questions = Array.from(form.querySelectorAll('.eco-question'));
		const segments = Array.from(form.querySelectorAll('.eco-progression__segment'));
		const precedent = form.querySelector('[data-action="precedent"]');
		const suivant = form.querySelector('[data-action="suivant"]');
		const envoyer = form.querySelector('[type="submit"]');
		const chargement = document.getElementById('eco-chargement');
		let actuelle = 0;

		form.querySelector('.eco-progression').hidden = false;
		questions.forEach((q) => { q.tabIndex = -1; });

		function afficher(index, focus) {
			actuelle = index;
			questions.forEach((q, i) => { q.hidden = i !== index; });
			segments.forEach((s, i) => s.classList.toggle('is-fait', i <= index));
			precedent.hidden = index === 0;
			suivant.hidden = index === questions.length - 1;
			envoyer.hidden = index !== questions.length - 1;
			if (focus) questions[index].focus();
		}

		function valider(question) {
			const choisie = question.querySelector('input:checked');
			const erreur = question.querySelector('.eco-erreur');
			question.classList.toggle('is-invalide', !choisie);
			erreur.textContent = choisie ? '' : 'Choisis une réponse pour continuer.';
			if (!choisie) question.querySelector('input').focus();
			return Boolean(choisie);
		}

		questions.forEach((q) => q.addEventListener('change', () => {
			q.classList.remove('is-invalide');
			q.querySelector('.eco-erreur').textContent = '';
		}));

		suivant.addEventListener('click', () => {
			if (valider(questions[actuelle])) afficher(actuelle + 1, true);
		});
		precedent.addEventListener('click', () => afficher(actuelle - 1, true));

		form.addEventListener('submit', async (evenement) => {
			evenement.preventDefault();
			const manquante = questions.findIndex((q) => !q.querySelector('input:checked'));
			if (manquante !== -1) {
				afficher(manquante, false);
				valider(questions[manquante]);
				return;
			}

			const reponses = Object.fromEntries(new FormData(form));
			form.hidden = true;
			chargement.hidden = false;
			chargement.querySelector('h2').focus();
			const barre = chargement.querySelector('progress');
			const debut = performance.now();
			const avancer = (maintenant) => {
				barre.value = Math.min(100, ((maintenant - debut) / DUREE_CALCUL) * 100);
				if (barre.value < 100) requestAnimationFrame(avancer);
			};
			requestAnimationFrame(avancer);

			try {
				const donnees = await chargerDefis();
				const ancienne = lireSemaine();
				if (ancienne) archiverSemaine(ancienne, donnees);
				enregistrerSemaine({ defis: choisirDefis(reponses, donnees), reussis: [], debut: aujourdhui(), reponses });
				setTimeout(() => { window.location.href = adresse('/ma-semaine/'); }, DUREE_CALCUL);
			} catch (e) {
				chargement.hidden = true;
				form.hidden = false;
				afficher(questions.length - 1, false);
				questions[questions.length - 1].querySelector('.eco-erreur').textContent = 'Le calcul a échoué : vérifie ta connexion, puis clique à nouveau sur « Voir mes 3 défis ».';
			}
		});

		afficher(0, false);
	}

	/* ------------------------------------------------------------------ */
	/* Ma semaine                                                           */
	/* ------------------------------------------------------------------ */

	function maSemaine() {
		const zone = document.getElementById('eco-semaine');
		if (!zone) return;

		const semaine = lireSemaine();
		if (!semaine || !semaine.defis.length) {
			zone.replaceChildren(etatVide('Pas encore de défis cette semaine',
				'Réponds à 4 questions et on te propose 3 défis faits pour toi.', '/je-commence/', 'Faire le diagnostic'));
			return;
		}

		const message = prendreMessage();

		function afficher(donnees, annonce) {
			const defis = defisDeLaSemaine(semaine, donnees);
			const objectif = somme(defis, 'gain_euros');
			const profil = lireProfil();

			const cartes = defis.map((defi) => {
				const reussi = semaine.reussis.includes(defi.id);
				let action = null;
				if (!reussi) {
					action = el('button', { type: 'button', classe: 'eco-card__action', texte: "J'ai réussi ce défi", 'aria-label': "J'ai réussi le défi « " + defi.titre + ' »' });
					action.addEventListener('click', () => {
						semaine.reussis.push(defi.id);
						enregistrerSemaine(semaine);
						const bravo = 'Bravo' + (profil ? ' ' + profil.prenom : '') + ', défi « ' + minuscule(defi.titre) + ' » réussi' + (typeof defi.gain_euros === 'number' ? ' : + ' + euros(defi.gain_euros) : '') + ' !';
						afficher(donnees, bravo);
					});
				}
				return carteDefi(defi, donnees, { reussi, action });
			});

			const aRemplacer = defis.find((d) => !semaine.reussis.includes(d.id));
			const principal = el('div', { classe: 'eco-disposition__principal' },
				el('h2', { classe: 'eco-titre-section', texte: defis.length === NB_DEFIS ? 'Tes 3 défis' : 'Tes défis' }),
				el('div', { classe: 'eco-cartes-liste' }, cartes),
				aRemplacer ? el('p', { classe: 'eco-lien-fleche' },
					el('a', { href: adresse('/defi-de-rechange/?d=' + encodeURIComponent(aRemplacer.id)), texte: "Bloqué sur un défi ? On t'en propose un autre" })) : null,
				el('p', {}, el('a', { classe: 'eco-bouton-secondaire', href: adresse('/mon-bilan/'), texte: 'Voir mon bilan de la semaine' })),
				profil ? null : el('p', { classe: 'eco-note' }, 'Garde ta semaine sur tous tes appareils : ', el('a', { href: adresse('/creer-mon-compte/'), texte: 'crée ton compte' }), '.'));

			const lateral = el('div', { classe: 'eco-disposition__lateral' },
				el('h2', { classe: 'eco-titre-section', texte: 'Tes économies' }),
				jauges(defis, semaine.reussis));

			const texteBandeau = annonce || message;
			const banniere = texteBandeau ? bandeau(texteBandeau) : null;

			zone.replaceChildren(...[
				el('p', { classe: 'eco-sous-titre', texte: 'Jour ' + jourDeLaSemaine(semaine) + ' sur 7 · Objectif : ' + euros(objectif) }),
				banniere,
				el('div', { classe: 'eco-disposition' }, principal, lateral),
			].filter(Boolean));

			if (annonce && banniere) banniere.focus();
		}

		const lancer = () => chargerDefis().then((d) => afficher(d)).catch(() => erreurChargement(zone, lancer));
		lancer();
	}

	/* ------------------------------------------------------------------ */
	/* Tous les défis : catalogue + filtres                                 */
	/* ------------------------------------------------------------------ */

	function tousLesDefis() {
		const zone = document.getElementById('eco-catalogue');
		if (!zone) return;

		const filtres = document.querySelector('.eco-filtres');
		const compteur = document.querySelector('.eco-compteur');
		let donnees = null;

		function afficher(filtre) {
			const liste = donnees.defis.filter((d) => filtre === 'tous' || d.theme === filtre || (filtre === 'facile' && d.niveau === 'Facile'));
			zone.replaceChildren(...(liste.length
				? liste.map((d) => carteDefi(d, donnees, { niveau: 2, duree: false, precaution: false }))
				: [el('p', { classe: 'eco-note', texte: 'Aucun défi pour ce filtre pour le moment.' })]));
			compteur.textContent = liste.length + (liste.length > 1 ? ' défis affichés' : ' défi affiché');
		}

		filtres.addEventListener('click', (evenement) => {
			const bouton = evenement.target.closest('[data-filtre]');
			if (!bouton || !donnees) return;
			filtres.querySelectorAll('[data-filtre]').forEach((b) => b.setAttribute('aria-pressed', String(b === bouton)));
			afficher(bouton.dataset.filtre);
		});

		const lancer = () => chargerDefis()
			.then((d) => {
				donnees = d;
				filtres.hidden = false;
				afficher('tous');
			})
			.catch(() => erreurChargement(zone, lancer));
		lancer();
	}

	/* ------------------------------------------------------------------ */
	/* Fiche défi (/defi/?d=identifiant)                                    */
	/* ------------------------------------------------------------------ */

	function ficheDefi() {
		const fiche = document.getElementById('eco-fiche');
		if (!fiche) return;

		const visuel = fiche.querySelector('.eco-fiche__visuel');
		const texte = fiche.querySelector('.eco-fiche__texte');
		const titre = document.getElementById('eco-fiche-titre');

		function afficher(donnees) {
			const defi = donnees.defis.find((d) => d.id === parametre('d'));
			if (!defi) {
				titre.textContent = 'Défi introuvable';
				texte.replaceChildren(titre, el('p', {}, "Ce défi n'existe pas ou n'est plus proposé. ", el('a', { href: adresse('/tous-les-defis/'), texte: 'Voir tous les défis' }), '.'));
				return;
			}

			document.title = defi.titre + ' · ' + document.title.split(/ [–|·-] /).pop();
			titre.textContent = defi.titre;

			visuel.replaceChildren(defi.illustration
				? el('img', { src: image(defi.illustration), alt: defi.illustration_alt || '' })
				: el('img', { classe: 'eco-fiche__symbole', src: image(defi.icone), alt: '' }));

			const impacts = typeof defi.gain_euros === 'number' ? ['économisés cette semaine'] : ['estimation en cours'];
			if (defi.eau_litres > 0) impacts.push('−' + litres(defi.eau_litres) + " d'eau");
			if (defi.co2_kg > 0) impacts.push('−' + kilos(defi.co2_kg) + ' de CO₂');

			const semaine = lireSemaine();
			let action;
			if (semaine && semaine.defis.includes(defi.id)) {
				action = el('p', {}, 'Ce défi fait partie de ta semaine. ', el('a', { href: adresse('/ma-semaine/'), texte: 'Voir ma semaine' }));
			} else if (semaine && semaine.defis.length >= NB_DEFIS) {
				action = el('p', { classe: 'eco-note' }, 'Ta semaine a déjà 3 défis : remplace-en un depuis ', el('a', { href: adresse('/ma-semaine/'), texte: 'Ma semaine' }), '.');
			} else {
				action = el('button', { type: 'button', classe: 'wp-element-button eco-bouton-large', texte: 'Je relève ce défi' });
				action.addEventListener('click', () => {
					const nouvelle = semaine || { defis: [], reussis: [], debut: aujourdhui(), reponses: {} };
					nouvelle.defis.push(defi.id);
					enregistrerSemaine(nouvelle);
					poserMessage('Défi ajouté à ta semaine : « ' + defi.titre + ' ».');
					window.location.href = adresse('/ma-semaine/');
				});
			}

			const source = 'Source : ' + defi.source + (defi.etat_source && defi.etat_source !== 'vérifiée' ? ' (' + defi.etat_source + ')' : '');
			texte.replaceChildren(...[
				el('p', { classe: 'eco-pastille', texte: donnees.themes[defi.theme] || defi.theme }),
				titre,
				el('p', { classe: 'eco-fiche__gain', texte: typeof defi.gain_euros === 'number' ? euros(defi.gain_euros) : 'Gain à calculer' }),
				el('p', { classe: 'eco-note', texte: impacts.join(' · ') }),
				el('h2', { classe: 'eco-titre-section', texte: 'Comment faire' }),
				el('ol', { classe: 'eco-fiche__etapes' }, defi.etapes.map((etape) => el('li', { texte: etape }))),
				defi.precaution ? avertissement(defi.precaution) : null,
				el('p', { classe: 'eco-note', texte: source }),
				action,
			].filter(Boolean));
		}

		const lancer = () => chargerDefis().then(afficher).catch(() => erreurChargement(texte, lancer));
		lancer();
	}

	/* ------------------------------------------------------------------ */
	/* Défi de rechange — version simulée, sans IA                          */
	/* ------------------------------------------------------------------ */

	// Même thème et même gain d'abord, puis même thème, puis même gain, puis
	// le premier défi libre du catalogue. La raison choisie partira vers l'IA
	// quand elle sera branchée (séance 7) ; ici, elle n'est pas utilisée.
	function proposerRechange(actuel, semaine, donnees) {
		const libres = donnees.defis.filter((d) => !semaine.defis.includes(d.id));
		const memeGain = (d) => d.gain_euros === actuel.gain_euros;
		return libres.find((d) => d.theme === actuel.theme && memeGain(d))
			|| libres.find((d) => d.theme === actuel.theme)
			|| libres.find(memeGain)
			|| libres[0]
			|| null;
	}

	function defiDeRechange() {
		const zone = document.getElementById('eco-rechange');
		if (!zone) return;

		const actuelTexte = document.getElementById('eco-defi-actuel');
		const form = zone.querySelector('form');
		const section = zone.querySelector('.eco-rechange__propose');
		const semaine = lireSemaine();

		if (!semaine) {
			form.hidden = true;
			actuelTexte.replaceChildren("Tu n'as pas encore de défis cette semaine. ", el('a', { href: adresse('/je-commence/'), texte: 'Faire le diagnostic' }), '.');
			return;
		}

		function afficher(donnees) {
			const defis = defisDeLaSemaine(semaine, donnees);
			const actuel = defis.find((d) => d.id === parametre('d') && !semaine.reussis.includes(d.id))
				|| defis.find((d) => !semaine.reussis.includes(d.id));
			if (!actuel) {
				form.hidden = true;
				actuelTexte.replaceChildren('Tous tes défis sont réussis : bravo ! ', el('a', { href: adresse('/mon-bilan/'), texte: 'Voir mon bilan' }), '.');
				return;
			}
			actuelTexte.textContent = 'Défi actuel : ' + minuscule(actuel.titre) + ' (' + gain(actuel) + ')';

			const question = form.querySelector('.eco-question');
			const erreur = form.querySelector('.eco-erreur');
			question.addEventListener('change', () => { erreur.textContent = ''; question.classList.remove('is-invalide'); });

			form.addEventListener('submit', (evenement) => {
				evenement.preventDefault();
				if (!form.querySelector('input:checked')) {
					erreur.textContent = "Choisis ce qui te bloque pour qu'on te propose un autre défi.";
					question.classList.add('is-invalide');
					form.querySelector('input').focus();
					return;
				}

				const propose = proposerRechange(actuel, semaine, donnees);
				section.hidden = false;
				const carte = section.querySelector('.eco-rechange__carte');
				const prendre = section.querySelector('[data-action="prendre"]');
				const titre = section.querySelector('h2');
				if (!propose) {
					titre.textContent = 'Aucun autre défi pour le moment';
					carte.replaceChildren(el('p', { texte: 'Tous les défis du catalogue sont déjà dans ta semaine.' }));
					prendre.hidden = true;
				} else {
					titre.textContent = memeGainTexte(propose, actuel);
					carte.replaceChildren(carteDefi(propose, donnees));
					prendre.hidden = false;
					prendre.onclick = () => {
						semaine.defis = semaine.defis.map((id) => (id === actuel.id ? propose.id : id));
						enregistrerSemaine(semaine);
						poserMessage('Défi remplacé ! ' + (propose.gain_euros === actuel.gain_euros ? 'Même gain' : 'Nouveau gain') + ' : ' + gain(propose) + '.');
						window.location.href = adresse('/ma-semaine/');
					};
				}
				titre.tabIndex = -1;
				titre.focus();
			});
		}

		const memeGainTexte = (propose, actuel) => (propose.gain_euros === actuel.gain_euros ? 'Défi proposé, même gain' : 'Défi proposé');
		const lancer = () => chargerDefis().then(afficher).catch(() => erreurChargement(actuelTexte, lancer));
		lancer();
	}

	/* ------------------------------------------------------------------ */
	/* Créer mon compte — validation HTML d'abord, messages en JavaScript   */
	/* ------------------------------------------------------------------ */

	function creerMonCompte() {
		const form = document.getElementById('eco-compte');
		if (!form) return;

		const champs = [
			{ input: form.prenom, erreur: 'erreur-prenom', message: (v) => (v.valueMissing || !form.prenom.value.trim() ? 'Écris ton prénom.' : '') },
			{ input: form.email, erreur: 'erreur-email', message: (v) => (v.valueMissing ? 'Écris ton adresse e-mail.' : v.typeMismatch || !/\.[a-z]{2,}$/i.test(form.email.value) ? 'Entre une adresse du type nom@domaine.be.' : '') },
			{ input: form.mot_de_passe, erreur: 'erreur-mdp', message: (v) => (v.valueMissing ? 'Choisis un mot de passe.' : v.tooShort || form.mot_de_passe.value.length < 8 ? 'Ton mot de passe doit contenir au moins 8 caractères.' : '') },
		];

		const profil = lireProfil();
		if (profil) form.prenom.value = profil.prenom;
		form.querySelector('[type="submit"]').disabled = false;

		function verifier(champ) {
			const texte = champ.message(champ.input.validity);
			document.getElementById(champ.erreur).textContent = texte;
			champ.input.setAttribute('aria-invalid', String(Boolean(texte)));
			return !texte;
		}

		champs.forEach((champ) => champ.input.addEventListener('input', () => {
			if (champ.input.getAttribute('aria-invalid') === 'true') verifier(champ);
		}));

		form.addEventListener('submit', (evenement) => {
			evenement.preventDefault();
			const invalides = champs.filter((champ) => !verifier(champ));
			if (invalides.length) {
				invalides[0].input.focus();
				return;
			}
			// Prototype : seul le prénom est gardé, dans le navigateur.
			ecrire(CLES.profil, { prenom: form.prenom.value.trim(), depuis: (profil && profil.depuis) || aujourdhui().slice(0, 7) });
			form.reset();
			window.location.href = adresse('/compte-cree/');
		});
	}

	function compteCree() {
		const titre = document.querySelector('.eco-confirmation__titre');
		const profil = lireProfil();
		if (titre && profil) titre.textContent = 'Ton compte est créé, ' + profil.prenom + ' !';
	}

	/* ------------------------------------------------------------------ */
	/* Mon bilan + « Partager mon résultat »                                */
	/* ------------------------------------------------------------------ */

	function monBilan() {
		const zone = document.getElementById('eco-bilan');
		if (!zone) return;

		const modale = document.getElementById('eco-partage');
		const semaine = lireSemaine();
		const historique = lire(CLES.historique, []);

		function profilCarte() {
			const profil = lireProfil();
			const mois = profil ? new Date(profil.depuis + '-01').toLocaleDateString('fr-BE', { month: 'short', year: 'numeric' }) : '';
			const blocs = [
				el('h2', { classe: 'screen-reader-text', texte: 'Mon compte' }),
				el('div', { classe: 'eco-profil' },
					el('span', { classe: 'eco-profil__avatar' }, el('img', { src: image('icone-compte.svg'), alt: '', width: 24, height: 24 })),
					el('div', { classe: 'eco-profil__infos' },
						el('p', { classe: 'eco-profil__nom', texte: profil ? profil.prenom : 'Invité·e' }),
						el('p', { classe: 'eco-profil__detail', texte: profil ? 'Membre depuis ' + mois : 'Pas encore de compte' })),
					el('a', { classe: 'eco-lien-simple', href: adresse('/creer-mon-compte/'), texte: profil ? 'Modifier' : 'Créer mon compte' })),
			];
			if (profil) {
				const sortir = el('button', { type: 'button', classe: 'eco-lien-simple', texte: 'Se déconnecter' });
				sortir.addEventListener('click', () => {
					effacer(CLES.profil);
					const lateral = zone.querySelector('.eco-disposition__lateral');
					lateral.replaceChildren(...profilCarte(), el('p', { classe: 'eco-note', role: 'status', texte: 'Tu es déconnecté·e.' }));
				});
				blocs.push(el('p', {}, sortir));
			}
			return blocs;
		}

		function afficher(donnees) {
			if (!semaine) {
				zone.replaceChildren(el('div', { classe: 'eco-disposition' },
					el('div', { classe: 'eco-disposition__principal' }, etatVide('Pas encore de bilan',
						'Fais le diagnostic pour recevoir tes 3 défis de la semaine.', '/je-commence/', 'Faire le diagnostic')),
					el('div', { classe: 'eco-disposition__lateral' }, profilCarte())));
				return;
			}

			const defis = defisDeLaSemaine(semaine, donnees);
			const reussis = defis.filter((d) => semaine.reussis.includes(d.id));
			const total = somme(reussis, 'gain_euros');
			const detail = 'économisés cette semaine · ' + reussis.length + (reussis.length > 1 ? ' défis' : ' défi') + ' sur ' + defis.length;
			const cumul = somme(historique, 'total') + total;
			const nbSemaines = historique.length + 1;

			const nouvelle = el('button', { type: 'button', classe: 'wp-element-button', texte: 'Lancer une nouvelle semaine' });
			nouvelle.addEventListener('click', () => {
				archiverSemaine(semaine, donnees);
				effacer(CLES.semaine);
				window.location.href = adresse('/je-commence/');
			});

			const partager = el('button', { type: 'button', classe: 'eco-bouton-secondaire', texte: 'Partager mon résultat' });
			partager.addEventListener('click', () => {
				modale.querySelector('[data-total]').textContent = euros(total);
				modale.querySelector('[data-detail]').textContent = detail;
				modale.querySelector('[data-message]').textContent = '';
				modale.showModal();
			});

			zone.replaceChildren(el('div', { classe: 'eco-disposition' },
				el('div', { classe: 'eco-disposition__principal' },
					el('div', { classe: 'eco-total' },
						el('p', { classe: 'eco-total__chiffre', texte: euros(total) }),
						el('p', { classe: 'eco-total__texte', texte: detail })),
					jauges(defis, semaine.reussis),
					el('p', { classe: 'eco-cumul' }, el('span', { texte: 'Depuis le début' }), el('strong', { texte: euros(cumul) + ' · ' + nbSemaines + (nbSemaines > 1 ? ' semaines' : ' semaine') })),
					el('div', { classe: 'eco-boutons eco-boutons--colonne eco-boutons--bilan' }, nouvelle, partager)),
				el('div', { classe: 'eco-disposition__lateral' }, profilCarte())));
		}

		// Fenêtre de partage
		if (modale) {
			const message = modale.querySelector('[data-message]');
			modale.querySelector('[data-action="fermer"]').addEventListener('click', () => modale.close());
			modale.addEventListener('click', (evenement) => { if (evenement.target === modale) modale.close(); });

			modale.querySelector('[data-action="copier"]').addEventListener('click', async () => {
				try {
					await navigator.clipboard.writeText(CONFIG.homeUrl);
					message.textContent = 'Lien copié : colle-le dans un message.';
				} catch (e) {
					message.textContent = 'Copie ce lien : ' + CONFIG.homeUrl;
				}
			});

			modale.querySelector('[data-action="image"]').addEventListener('click', () => {
				const style = getComputedStyle(document.body);
				const couleur = (nom, secours) => style.getPropertyValue('--wp--preset--color--' + nom).trim() || secours;
				const police = style.getPropertyValue('--wp--preset--font-family--titres').trim() || 'sans-serif';
				const toile = document.createElement('canvas');
				toile.width = 1080;
				toile.height = 1080;
				const ctx = toile.getContext('2d');
				ctx.fillStyle = couleur('principale-douce', '#FFE9DF');
				ctx.fillRect(0, 0, 1080, 1080);
				ctx.fillStyle = couleur('texte', '#123B2C');
				ctx.textAlign = 'center';
				ctx.font = '700 180px ' + police;
				ctx.fillText(modale.querySelector('[data-total]').textContent, 540, 520);
				ctx.font = '600 48px ' + police;
				ctx.fillText(modale.querySelector('[data-detail]').textContent.split(' · ')[0], 540, 620);
				ctx.fillText('avec EcoLife', 540, 690);
				toile.toBlob((blob) => {
					const lien = el('a', { href: URL.createObjectURL(blob), download: 'mon-resultat-ecolife.png' });
					document.body.append(lien);
					lien.click();
					lien.remove();
					message.textContent = 'Image téléchargée.';
				});
			});
		}

		const lancer = () => chargerDefis().then(afficher).catch(() => erreurChargement(zone, lancer));
		lancer();
	}

	/* ------------------------------------------------------------------ */
	/* Démarrage                                                            */
	/* ------------------------------------------------------------------ */

	marquerPageEnCours();
	diagnostic();
	maSemaine();
	tousLesDefis();
	ficheDefi();
	defiDeRechange();
	creerMonCompte();
	compteCree();
	monBilan();
})();
