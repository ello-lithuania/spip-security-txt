<?php

// This is a SPIP language file  --  Ceci est un fichier langue de SPIP

return [

	// A
	'adresse' => 'Public address',
	'adresse_nginx' => 'With nginx, in the server block:',
	'adresse_norme' => 'Researchers and tools look for it at this address:',
	'adresse_regle' => 'To make it respond, add a rule to the server configuration. With Apache, in the .htaccess file, next to the robots.txt rule:',
	'adresse_texte' => 'The file is always available here:',
	'alerte_bientot' => 'The security.txt file expires in @jours@ day(s).',
	'alerte_expire' => 'The security.txt file has expired.',
	'alerte_lien' => 'Check the contact and the date',
	'apercu' => 'File preview',
	'apercu_vide' => 'Nothing is published until the contact and the date are saved.',

	// E
	'erreur_cle' => 'Enter an https://, openpgp4fpr: or dns: address.',
	'erreur_contact' => 'Each line must be an email, an https:// address or a tel:+33… number.',
	'erreur_contact_vide' => 'Enter at least one contact: RFC 9116 requires this field.',
	'erreur_date' => 'Enter a valid date.',
	'erreur_date_lointaine' => 'Choose a date less than a year away, as RFC 9116 recommends.',
	'erreur_date_passee' => 'This date has already passed.',
	'erreur_https' => 'The address must start with https://',
	'erreur_langues' => 'Use language codes separated by commas, for example: fr, en',
	'explication_acknowledgments' => 'https:// page thanking people who reported a vulnerability.',
	'explication_contact' => 'One address per line, preferred one first: email, https:// page or tel:+33…',
	'explication_csaf' => 'https:// address of provider-metadata.json, if you publish CSAF advisories.',
	'explication_encryption' => 'https:// address of the public key, openpgp4fpr: fingerprint or dns: record. Do not paste the key itself.',
	'explication_expires' => 'One year at most. A reminder appears in the private area 30 days before this date.',
	'explication_hiring' => 'https:// page of your security job offers.',
	'explication_langues' => 'Codes separated by commas, for example: fr, en',
	'explication_policy' => 'https:// page explaining how to report a vulnerability.',

	// L
	'label_acknowledgments' => 'Acknowledgments',
	'label_contact' => 'Contact',
	'label_csaf' => 'CSAF',
	'label_encryption' => 'Encryption key',
	'label_expires' => 'Valid until',
	'label_hiring' => 'Hiring',
	'label_langues' => 'Languages understood',
	'label_policy' => 'Disclosure policy',

	// T
	'titre_formulaire' => 'Security contact for this site',
	'titre_menu' => 'security.txt',
	'titre_page' => 'security.txt',
];
