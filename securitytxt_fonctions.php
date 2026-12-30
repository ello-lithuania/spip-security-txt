<?php

/**
 * Filtres du plugin security.txt pour les squelettes
 */

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

/**
 * Contenu du fichier security.txt d'après la configuration enregistrée
 *
 * Usage : `[(#VAL|securitytxt_contenu)]`
 */
function filtre_securitytxt_contenu_dist($rien = null): string {
	include_spip('inc/config');
	include_spip('inc/securitytxt');

	return securitytxt_generer(
		(array) lire_config('securitytxt', []),
		securitytxt_url_canonique($GLOBALS['meta']['adresse_site'] ?? '')
	);
}

/**
 * Adresse publique normalisée du fichier : https://domaine/.well-known/security.txt
 */
function filtre_securitytxt_url_dist($rien = null): string {
	include_spip('inc/securitytxt');

	return securitytxt_url_canonique($GLOBALS['meta']['adresse_site'] ?? '');
}
