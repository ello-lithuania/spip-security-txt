<?php

/**
 * Fabriquer et contrôler le contenu d'un security.txt (RFC 9116)
 *
 * Ces fonctions ne lisent ni la base ni la configuration : on peut les
 * tester sans SPIP (voir tests/).
 */

if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

/** Nombre de jours avant l'expiration à partir duquel on prévient */
defined('_SECURITYTXT_ALERTE_JOURS') || define('_SECURITYTXT_ALERTE_JOURS', 30);

/**
 * Champs du fichier qui contiennent des adresses, dans l'ordre d'écriture
 *
 * @return array<string, string> nom de la saisie => nom du champ dans le fichier
 */
function securitytxt_champs_url(): array {
	return [
		'encryption' => 'Encryption',
		'acknowledgments' => 'Acknowledgments',
		'policy' => 'Policy',
		'hiring' => 'Hiring',
		'csaf' => 'CSAF',
	];
}

/**
 * Découper une saisie : une valeur par ligne, lignes vides ignorées
 */
function securitytxt_lignes($saisie): array {
	$lignes = array_map('trim', preg_split('/\R/u', (string) $saisie) ?: []);

	return array_values(array_filter($lignes, 'strlen'));
}

/**
 * Normaliser un contact : « moi@exemple.org » devient « mailto:moi@exemple.org »
 *
 * @return string adresse utilisable, ou chaîne vide si elle n'est pas valide
 */
function securitytxt_normaliser_contact(string $contact): string {
	$contact = trim($contact);
	if (preg_match('/[\s\x00-\x1f\x7f]/', $contact)) {
		// on accepte les espaces dans un numéro de téléphone, nulle part ailleurs
		if (!preg_match('/^tel:[+0-9 .()-]+$/i', $contact)) {
			return '';
		}
		$contact = preg_replace('/[ .()]/', '', $contact);
	}
	if (filter_var($contact, FILTER_VALIDATE_EMAIL)) {
		return 'mailto:' . $contact;
	}
	if (preg_match('/^mailto:([^?]+)(\?.*)?$/i', $contact, $r)) {
		return filter_var($r[1], FILTER_VALIDATE_EMAIL) ? $contact : '';
	}
	if (preg_match('/^tel:\+?[0-9][0-9-]+$/i', $contact)) {
		return $contact;
	}

	return securitytxt_est_https($contact) ? $contact : '';
}

/**
 * La RFC impose https:// pour les adresses web
 */
function securitytxt_est_https(string $url): bool {
	return (bool) preg_match('/^https:\/\//i', $url) && filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Une clé de chiffrement peut aussi être donnée par une empreinte ou par DNS
 */
function securitytxt_est_cle(string $uri): bool {
	return securitytxt_est_https($uri)
		|| preg_match('/^openpgp4fpr:[0-9a-f]{40,64}$/i', $uri)
		|| preg_match('/^dns:[^\s]+$/i', $uri);
}

/**
 * Lire une date « AAAA-MM-JJ »
 *
 * @return int|null horodatage de la fin de ce jour (UTC), null si la date n'existe pas
 */
function securitytxt_fin_de_jour(string $date): ?int {
	if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', trim($date), $r) || !checkdate((int) $r[2], (int) $r[3], (int) $r[1])) {
		return null;
	}

	return gmmktime(23, 59, 59, (int) $r[2], (int) $r[3], (int) $r[1]);
}

/**
 * Contrôler les valeurs saisies
 *
 * @return array<string, string> nom de la saisie => clé de langue de l'erreur
 */
function securitytxt_verifier(array $valeurs, int $maintenant): array {
	$erreurs = [];

	$contacts = securitytxt_lignes($valeurs['contact'] ?? '');
	if (!$contacts) {
		$erreurs['contact'] = 'erreur_contact_vide';
	} elseif (in_array('', array_map('securitytxt_normaliser_contact', $contacts), true)) {
		$erreurs['contact'] = 'erreur_contact';
	}

	$fin = securitytxt_fin_de_jour((string) ($valeurs['expires'] ?? ''));
	if ($fin === null) {
		$erreurs['expires'] = 'erreur_date';
	} elseif ($fin <= $maintenant) {
		$erreurs['expires'] = 'erreur_date_passee';
	} elseif ($fin > strtotime('+1 year +1 day', $maintenant)) {
		$erreurs['expires'] = 'erreur_date_lointaine';
	}

	foreach (array_keys(securitytxt_champs_url()) as $champ) {
		$test = $champ === 'encryption' ? 'securitytxt_est_cle' : 'securitytxt_est_https';
		foreach (securitytxt_lignes($valeurs[$champ] ?? '') as $url) {
			if (!$test($url)) {
				$erreurs[$champ] = $champ === 'encryption' ? 'erreur_cle' : 'erreur_https';
			}
		}
	}

	$langues = trim((string) ($valeurs['langues'] ?? ''));
	if ($langues !== '' && !preg_match('/^[a-z]{2,3}(-[a-z0-9]{2,8})*(\s*,\s*[a-z]{2,3}(-[a-z0-9]{2,8})*)*$/i', $langues)) {
		$erreurs['langues'] = 'erreur_langues';
	}

	return $erreurs;
}

/**
 * Adresse du fichier, toujours à la racine du domaine même si SPIP est dans un sous-dossier
 */
function securitytxt_url_canonique(string $adresse_site): string {
	$u = parse_url($adresse_site);
	if (empty($u['scheme']) || empty($u['host'])) {
		return '';
	}

	return $u['scheme'] . '://' . $u['host'] . (isset($u['port']) ? ':' . $u['port'] : '') . '/.well-known/security.txt';
}

/**
 * Écrire le fichier
 *
 * @return string contenu, ou chaîne vide s'il manque un champ obligatoire
 */
function securitytxt_generer(array $valeurs, string $canonique = ''): string {
	$contacts = array_filter(array_map('securitytxt_normaliser_contact', securitytxt_lignes($valeurs['contact'] ?? '')));
	$fin = securitytxt_fin_de_jour((string) ($valeurs['expires'] ?? ''));
	if (!$contacts || $fin === null) {
		return '';
	}

	$lignes = [];
	foreach ($contacts as $contact) {
		$lignes[] = 'Contact: ' . $contact;
	}
	$lignes[] = 'Expires: ' . gmdate('Y-m-d\TH:i:s\Z', $fin);
	foreach (securitytxt_champs_url() as $champ => $nom) {
		foreach (securitytxt_lignes($valeurs[$champ] ?? '') as $url) {
			$lignes[] = $nom . ': ' . $url;
		}
	}
	if ($langues = securitytxt_lignes(str_replace(',', "\n", (string) ($valeurs['langues'] ?? '')))) {
		$lignes[] = 'Preferred-Languages: ' . implode(', ', $langues);
	}
	if (securitytxt_est_https($canonique)) {
		$lignes[] = 'Canonical: ' . $canonique;
	}

	return implode("\n", $lignes) . "\n";
}

/**
 * Où en est le fichier ?
 *
 * @return array{etat: string, jours: int} etat : absent, valide, bientot ou expire
 */
function securitytxt_etat(array $valeurs, int $maintenant): array {
	$fin = securitytxt_fin_de_jour((string) ($valeurs['expires'] ?? ''));
	if ($fin === null || securitytxt_generer($valeurs) === '') {
		return ['etat' => 'absent', 'jours' => 0];
	}
	$jours = (int) floor(($fin - $maintenant) / 86400);
	if ($fin < $maintenant) {
		return ['etat' => 'expire', 'jours' => 0];
	}

	return ['etat' => $jours <= _SECURITYTXT_ALERTE_JOURS ? 'bientot' : 'valide', 'jours' => $jours];
}
