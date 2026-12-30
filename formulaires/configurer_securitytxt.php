<?php

/**
 * Formulaire de configuration du plugin security.txt
 */

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

include_spip('inc/config');
include_spip('inc/securitytxt');

/** Liste des saisies */
function configurer_securitytxt_saisies(): array {
	return array_merge(['contact', 'expires', 'langues'], array_keys(securitytxt_champs_url()));
}

function formulaires_configurer_securitytxt_charger_dist(): array {
	$config = (array) lire_config('securitytxt', []);
	$valeurs = [];
	foreach (configurer_securitytxt_saisies() as $nom) {
		$valeurs[$nom] = $config[$nom] ?? '';
	}
	if (!$config) {
		// proposer une date et la langue du site ; le contact reste à saisir
		$valeurs['expires'] = gmdate('Y-m-d', strtotime('+1 year'));
		$valeurs['langues'] = $GLOBALS['meta']['langue_site'] ?? 'fr';
	}

	return $valeurs;
}

function formulaires_configurer_securitytxt_verifier_dist(): array {
	$valeurs = [];
	foreach (configurer_securitytxt_saisies() as $nom) {
		$valeurs[$nom] = _request($nom);
	}
	$erreurs = [];
	foreach (securitytxt_verifier($valeurs, time()) as $nom => $cle) {
		$erreurs[$nom] = _T('securitytxt:' . $cle);
	}

	return $erreurs;
}

function formulaires_configurer_securitytxt_traiter_dist(): array {
	$config = [];
	foreach (configurer_securitytxt_saisies() as $nom) {
		$config[$nom] = implode("\n", securitytxt_lignes(_request($nom)));
	}
	ecrire_config('securitytxt', $config);

	// le fichier public est en cache
	include_spip('inc/invalideur');
	suivre_invalideur("id='securitytxt'");

	return ['message_ok' => _T('config_info_enregistree'), 'editable' => true];
}
