---
title: Installation et mise à jour
parent: Guide administrateur
nav_order: 1
---

# Installation et mise à jour

## Prérequis

| Composant | GLPI 11 (branche `GLPI_11`) | GLPI 12 (branche `GLPI_12`) |
|---|---|---|
| GLPI | 11.0.x | 12.0.x |
| Version du plugin | 1.1.x | 1.2.x |
| PHP | 8.2 ou plus, extension `curl` | 8.3 ou plus, extension `curl` |
| Réseau | Le serveur GLPI joint `login.microsoftonline.com` et `graph.microsoft.com` en HTTPS | idem |
| Microsoft 365 | SharePoint Online, et le droit de déclarer une application dans Microsoft Entra | idem |

La branche `GLPI_10` (version 1.0.3) est figée : elle ne reçoit plus de correctifs.

## Installer

1. Téléchargez l'archive de la version qui correspond à votre GLPI, depuis les
   [releases du dépôt](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/sharepointinfos/releases).
2. Décompressez-la dans le dossier `plugins` de GLPI : le dossier doit s'appeler `sharepointinfos`.
3. **Configuration → Plugins** : **Installer**, puis **Activer** le plugin **SharePoint Infos**.

L'installation crée la table de configuration (une seule ligne, vide) et donne le droit *Affichage des informations
clients* au profil de la personne qui installe. Les autres profils le reçoivent à la main (voir
[Configuration](configuration.md)).

## Mettre à jour

1. Remplacez le dossier `plugins/sharepointinfos` par celui de la nouvelle version.
2. **Configuration → Plugins** : cliquez sur **Mettre à jour** en face du plugin, puis **Activer** si GLPI le demande.

En ligne de commande : `php bin/console plugin:install sharepointinfos --force`, puis
`php bin/console plugin:activate sharepointinfos` (en tant qu'utilisateur du serveur web).

Tant que la mise à jour n'est pas lancée, GLPI affiche le plugin *À mettre à jour* et l'onglet disparaît des tickets.
La configuration est conservée.

## Les secrets et la clé de GLPI

Les sept valeurs de la configuration (identifiants, secret, adresses) sont **chiffrées avec la clé de GLPI**, celle
du fichier `config/glpicrypt.key`. Conséquences :

- si vous changez la clé avec `php bin/console security:change_key`, GLPI rechiffre aussi les valeurs du plugin ;
- si la clé est perdue ou remplacée sans cette commande, les valeurs deviennent illisibles. La page de configuration
  l'indique sous chaque champ concerné (*Valeur enregistrée illisible*) : ressaisissez-les. Un champ laissé vide
  garde l'ancienne valeur, au cas où la bonne clé serait remise en place ;
- en déplaçant GLPI sur un autre serveur, emportez `config/glpicrypt.key` avec la base.

Les mises à jour depuis les anciennes versions rechiffrent d'elles-mêmes les valeurs au format de GLPI ; une valeur
qui ne peut pas l'être est notée dans `files/_log/plugin-sharepointinfos.log`.

## Désinstaller

**Configuration → Plugins** : **Désactiver**, puis **Désinstaller**. La table de configuration et le droit du plugin
sont supprimés : la connexion à SharePoint sera à ressaisir après une réinstallation. La liste SharePoint n'est pas
touchée.
