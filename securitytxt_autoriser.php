<?php

/**
 * Autorisations du plugin security.txt
 */

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

/** Point d'entrée du pipeline `autoriser` */
function securitytxt_autoriser() {
}

/**
 * Configurer le plugin : les webmestres seulement
 */
function autoriser_securitytxt_configurer_dist(string $faire, string $type, $id, array $qui, array $opt): bool {
	return autoriser('webmestre', '', null, $qui, $opt);
}

/**
 * Voir l'entrée de menu : même règle que la page de configuration
 */
function autoriser_securitytxt_menu_dist(string $faire, string $type, $id, array $qui, array $opt): bool {
	return autoriser('configurer', '_securitytxt', null, $qui, $opt);
}
