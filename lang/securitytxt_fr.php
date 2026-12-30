<?php

// This is a SPIP language file  --  Ceci est un fichier langue de SPIP

return [

	// A
	'adresse' => 'Adresse publique',
	'adresse_nginx' => 'Avec nginx, dans le bloc server :',
	'adresse_norme' => 'Les chercheurs et les outils le cherchent à cette adresse :',
	'adresse_regle' => 'Pour qu’elle réponde, ajoutez une règle à la configuration du serveur. Avec Apache, dans le fichier .htaccess, à côté de la règle de robots.txt :',
	'adresse_texte' => 'Le fichier est toujours disponible ici :',
	'alerte_bientot' => 'Le fichier security.txt expire dans @jours@ jour(s).',
	'alerte_expire' => 'Le fichier security.txt a expiré.',
	'alerte_lien' => 'Vérifier le contact et la date',
	'apercu' => 'Aperçu du fichier',
	'apercu_vide' => 'Rien n’est publié tant que le contact et la date ne sont pas enregistrés.',

	// E
	'erreur_cle' => 'Indiquez une adresse https://, openpgp4fpr: ou dns:',
	'erreur_contact' => 'Chaque ligne doit être un e-mail, une adresse https:// ou un numéro tel:+33…',
	'erreur_contact_vide' => 'Indiquez au moins un contact : ce champ est obligatoire dans la RFC 9116.',
	'erreur_date' => 'Indiquez une date valide.',
	'erreur_date_lointaine' => 'Choisissez une date à moins d’un an, comme le recommande la RFC 9116.',
	'erreur_date_passee' => 'Cette date est déjà passée.',
	'erreur_https' => 'L’adresse doit commencer par https://',
	'erreur_langues' => 'Utilisez des codes de langue séparés par des virgules, par exemple : fr, en',
	'explication_acknowledgments' => 'Page https:// qui cite les personnes ayant signalé une faille.',
	'explication_contact' => 'Une adresse par ligne, la préférée en premier : e-mail, page https:// ou tel:+33…',
	'explication_csaf' => 'Adresse https:// du fichier provider-metadata.json, si vous publiez des avis au format CSAF.',
	'explication_encryption' => 'Adresse https:// de la clé publique, empreinte openpgp4fpr: ou enregistrement dns:. Ne collez pas la clé elle-même.',
	'explication_expires' => 'Un an au plus. Un rappel s’affiche dans l’espace privé 30 jours avant cette date.',
	'explication_hiring' => 'Page https:// de vos offres d’emploi en sécurité.',
	'explication_langues' => 'Codes séparés par des virgules, par exemple : fr, en',
	'explication_policy' => 'Page https:// qui explique comment signaler une faille.',

	// L
	'label_acknowledgments' => 'Remerciements',
	'label_contact' => 'Contact',
	'label_csaf' => 'CSAF',
	'label_encryption' => 'Clé de chiffrement',
	'label_expires' => 'Valable jusqu’au',
	'label_hiring' => 'Recrutement',
	'label_langues' => 'Langues comprises',
	'label_policy' => 'Politique de divulgation',

	// T
	'titre_formulaire' => 'Contact de sécurité du site',
	'titre_menu' => 'security.txt',
	'titre_page' => 'security.txt',
];
