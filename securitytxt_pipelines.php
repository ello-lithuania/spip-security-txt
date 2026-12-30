<?php

/**
 * Pipelines du plugin security.txt
 */

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

/**
 * Prévenir les webmestres avant (et après) la date d'expiration du fichier
 */
function securitytxt_alertes_auteur(array $flux): array {
	include_spip('inc/config');
	include_spip('inc/securitytxt');
	include_spip('inc/autoriser');

	$etat = securitytxt_etat((array) lire_config('securitytxt', []), time());
	if (
		!in_array($etat['etat'], ['bientot', 'expire'])
		|| !autoriser('configurer', '_securitytxt', null, $flux['args']['id_auteur'] ?? null)
	) {
		return $flux;
	}

	$texte = $etat['etat'] === 'expire'
		? _T('securitytxt:alerte_expire')
		: _T('securitytxt:alerte_bientot', ['jours' => $etat['jours']]);
	$flux['data'][] = $texte
		. ' <a href="' . generer_url_ecrire('configurer_securitytxt') . '">' . _T('securitytxt:alerte_lien') . '</a>';

	return $flux;
}
