<?php

/**
 * Tests des fonctions pures, sans SPIP : php tests/securitytxt.php
 */

define('_ECRIRE_INC_VERSION', 'tests');
require dirname(__DIR__) . '/inc/securitytxt.php';

$nb = 0;
$echecs = 0;
function verifie(string $quoi, $attendu, $obtenu): void {
	global $nb, $echecs;
	$nb++;
	if ($attendu !== $obtenu) {
		$echecs++;
		echo "ÉCHEC $quoi\n  attendu : " . var_export($attendu, true) . "\n  obtenu  : " . var_export($obtenu, true) . "\n";
	}
}

$t0 = gmmktime(12, 0, 0, 1, 15, 2027);

// contacts
foreach ([
	'moi@example.org' => 'mailto:moi@example.org',
	'mailto:moi@example.org' => 'mailto:moi@example.org',
	'mailto:moi@example.org?subject=Faille' => 'mailto:moi@example.org?subject=Faille',
	'https://example.org/contact' => 'https://example.org/contact',
	'tel:+33 1 23 45 67 89' => 'tel:+33123456789',
	'tel:+33-1-23-45-67-89' => 'tel:+33-1-23-45-67-89',
	'http://example.org' => '',
	'javascript:alert(1)' => '',
	'mailto:rien' => '',
	'n’importe quoi' => '',
	'https://example.org/a b' => '',
] as $saisie => $attendu) {
	verifie("contact $saisie", $attendu, securitytxt_normaliser_contact($saisie));
}

// clés
$empreinte = str_repeat('5f2d', 10);
verifie('clé https', true, securitytxt_est_cle('https://example.org/cle.asc'));
verifie('clé openpgp', true, securitytxt_est_cle("openpgp4fpr:$empreinte"));
verifie('clé dns', true, securitytxt_est_cle('dns:5d2d3ce._openpgpkey.example.org?type=OPENPGPKEY'));
verifie('clé collée', false, securitytxt_est_cle('-----BEGIN PGP PUBLIC KEY BLOCK-----'));

// dates
verifie('fin de jour', gmmktime(23, 59, 59, 6, 30, 2027), securitytxt_fin_de_jour('2027-06-30'));
verifie('30 février', null, securitytxt_fin_de_jour('2027-02-30'));
verifie('format français', null, securitytxt_fin_de_jour('30/06/2027'));

// vérification du formulaire
$ok = ['contact' => 'moi@example.org', 'expires' => '2027-06-30'];
verifie('minimum valide', [], securitytxt_verifier($ok, $t0));
verifie('un an jour pour jour', [], securitytxt_verifier(['expires' => '2028-01-15'] + $ok, $t0));
verifie('trop loin', ['expires' => 'erreur_date_lointaine'], securitytxt_verifier(['expires' => '2028-02-01'] + $ok, $t0));
verifie('passée', ['expires' => 'erreur_date_passee'], securitytxt_verifier(['expires' => '2027-01-14'] + $ok, $t0));
verifie('vide', ['contact' => 'erreur_contact_vide', 'expires' => 'erreur_date'], securitytxt_verifier([], $t0));
verifie('un contact faux sur deux', ['contact' => 'erreur_contact'], securitytxt_verifier(['contact' => "moi@example.org\nfaux"] + $ok, $t0));
verifie('http refusé', ['policy' => 'erreur_https'], securitytxt_verifier(['policy' => 'http://example.org'] + $ok, $t0));
verifie('langues', [], securitytxt_verifier(['langues' => 'fr, en, pt-BR'] + $ok, $t0));
verifie('langues fausses', ['langues' => 'erreur_langues'], securitytxt_verifier(['langues' => 'fr;en'] + $ok, $t0));

// adresse canonique
verifie('sous-dossier', 'https://example.org/.well-known/security.txt', securitytxt_url_canonique('https://example.org/blog'));
verifie('port', 'https://example.org:8443/.well-known/security.txt', securitytxt_url_canonique('https://example.org:8443'));
verifie('sans adresse', '', securitytxt_url_canonique(''));

// fichier
verifie(
	'fichier complet',
	"Contact: mailto:moi@example.org\nContact: https://example.org/contact\nExpires: 2027-06-30T23:59:59Z\n"
	. "Encryption: https://example.org/cle.asc\nPolicy: https://example.org/politique?a=1&b=2\n"
	. "Preferred-Languages: fr, en\nCanonical: https://example.org/.well-known/security.txt\n",
	securitytxt_generer([
		'contact' => "moi@example.org\r\n\r\nhttps://example.org/contact",
		'expires' => '2027-06-30',
		'encryption' => 'https://example.org/cle.asc',
		'policy' => 'https://example.org/politique?a=1&b=2',
		'langues' => 'fr,en',
	], 'https://example.org/.well-known/security.txt')
);
verifie('Canonical seulement en https', "Contact: mailto:moi@example.org\nExpires: 2027-06-30T23:59:59Z\n", securitytxt_generer($ok, 'http://localhost/.well-known/security.txt'));
verifie('rien sans contact', '', securitytxt_generer(['expires' => '2027-06-30']));
verifie('rien sans date', '', securitytxt_generer(['contact' => 'moi@example.org']));

// état
verifie('absent', 'absent', securitytxt_etat([], $t0)['etat']);
verifie('valide', 'valide', securitytxt_etat($ok, $t0)['etat']);
verifie('bientôt', ['etat' => 'bientot', 'jours' => 10], securitytxt_etat(['expires' => '2027-01-25'] + $ok, $t0));
verifie('expiré', 'expire', securitytxt_etat(['expires' => '2027-01-14'] + $ok, $t0)['etat']);

echo $echecs ? "$echecs échec(s) sur $nb\n" : "$nb tests réussis\n";
exit($echecs ? 1 : 0);
