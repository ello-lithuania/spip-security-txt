# security.txt pour SPIP

Publie le fichier `security.txt` d'un site SPIP (RFC 9116) : l'adresse à laquelle signaler une faille de sécurité.
Il se remplit dans un formulaire de l'espace privé, sans toucher aux squelettes.

![Page de configuration](https://raw.githubusercontent.com/ello-lithuania/spip-security-txt/main/.github/capture.png)

- SPIP 4.4 et plus
- Préfixe : `securitytxt`
- Aucune table, aucune dépendance

## Installation

Décompresser le [zip de la dernière version](https://github.com/ello-lithuania/spip-security-txt/releases/latest) dans
`plugins/`, activer « security.txt », puis ouvrir *Configuration > security.txt*.

Deux champs sont obligatoires : au moins un contact et une date d'expiration, à un an au plus. Tant qu'ils ne sont pas
enregistrés, rien n'est publié et la page répond 404.

## L'adresse /.well-known/security.txt

Le fichier répond tout de suite à `spip.php?page=security.txt`. La RFC demande `/.well-known/security.txt` : il faut
ajouter une règle au serveur.

Apache, dans `.htaccess`, à côté de la règle de `robots.txt` :

    RewriteRule ^\.well-known/security\.txt$ spip.php?page=security.txt [QSA,L]

nginx, dans le bloc `server` :

    location = /.well-known/security.txt { rewrite ^ /spip.php?page=security.txt last; }

Si SPIP est dans un sous-dossier, la règle va dans la configuration de la racine du domaine.

## Rappel avant l'expiration

Un fichier expiré ne doit plus être utilisé par les chercheurs. Les personnes qui ont accès à la configuration voient un
rappel dans l'espace privé 30 jours avant la date, puis une alerte une fois la date passée.

## Limites

- Le plugin ne signe pas le fichier avec OpenPGP.
- Il vérifie la forme des adresses, pas que les pages existent.
- La ligne `Canonical` n'est ajoutée que si l'adresse du site est en https.

## Tests

    php tests/securitytxt.php

## Utilisation de l'IA

Échelle [Dalia](https://daliascale.org/fr/) : **D4, généré par IA, dirigé par l'humain**. Le code, les textes et les tests
ont été écrits par un assistant IA. Le plugin a été installé et essayé sur un vrai SPIP 4.4.34 : formulaire, erreurs de
saisie, fichier public, alertes, règle Apache et désinstallation. La règle nginx n’a pas encore été essayée.

## Licence

GPL 3. Auteur : Justas Arbatauskis, [kokybiskasvetaine.lt](https://kokybiskasvetaine.lt/en/).
