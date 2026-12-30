<?php

/**
 * Installation et désinstallation du plugin security.txt
 */

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

/**
 * Rien à créer : la configuration est enregistrée dans la meta `securitytxt` par le formulaire
 */
function securitytxt_upgrade(string $nom_meta_base_version, string $version_cible): void {
	$maj = ['create' => []];

	include_spip('base/upgrade');
	maj_plugin($nom_meta_base_version, $version_cible, $maj);
}

/**
 * Effacer la configuration à la désinstallation
 */
function securitytxt_vider_tables(string $nom_meta_base_version): void {
	effacer_meta('securitytxt');
	effacer_meta($nom_meta_base_version);

	// ne pas continuer à servir le fichier depuis le cache des pages
	include_spip('inc/invalideur');
	suivre_invalideur('securitytxt');
}
