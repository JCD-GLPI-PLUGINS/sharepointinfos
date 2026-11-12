# SharePoint Infos

[![Documentation](https://img.shields.io/badge/documentation-en%20ligne-1f6feb?style=for-the-badge)](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/sharepointinfos/src/branch/GLPI_11/docs/index.md) ![GLPI](https://img.shields.io/badge/GLPI-10%20%7C%2011%20%7C%2012-0e8a16) ![Licence](https://img.shields.io/badge/licence-GPL%20v3-6e7781)

> 📖 **Documentation complète : [lire la documentation](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/sharepointinfos/src/branch/GLPI_11/docs/index.md)**
>
> Guide utilisateur pas à pas, guide administrateur et documentation développeur, avec des captures.

SharePoint Infos est un plugin pour GLPI qui affiche **dans le ticket** la fiche du client tenue dans une **liste SharePoint** : un onglet *Infos Clients* retrouve la ligne qui porte le nom de l'entité du ticket et en montre les colonnes (contacts, matériel, contrats, liens…). La liste est lue par **Microsoft Graph** ; le plugin ne la modifie jamais.

![La connexion SharePoint, avec des valeurs fictives](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/sharepointinfos/src/branch/GLPI_11/docs/images/config.png)

## Ce que fait le plugin

- **Onglet Infos Clients** dans chaque ticket : une fiche par ligne de la liste dont *Titre*, *Client* ou *Code Sage* porte le nom de l'entité.
- **Mise en forme** : liens cliquables, listes, pastilles de couleur pour les états (*Configuré*, *Compatible*, *Inconnu*).
- **Voir sur SharePoint** : la liste ouverte dans SharePoint, avec une recherche sur le client.
- **Test de connexion** : jeton, site, liste et lecture vérifiés en un clic.
- **Secrets chiffrés** avec la clé de GLPI, rechiffrés par GLPI s'il change de clé.
- **Droit de lecture** par profil.

## Versions

| GLPI | Branche | Version du plugin | Téléchargement |
|---|---|---|---|
| 12.0.x | [`GLPI_12`](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/sharepointinfos/src/branch/GLPI_12) | 1.2.1 | pas encore publiée |
| 11.0 à 11.2 | [`GLPI_11`](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/sharepointinfos/src/branch/GLPI_11) | 1.1.3 | [SharePointInfos-glpi_11-1.1.3](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/sharepointinfos/releases/tag/SharePointInfos-glpi_11-1.1.3) |
| 10.0 à 10.2 | [`GLPI_10`](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/sharepointinfos/src/branch/GLPI_10) | 1.0.3 (figée) | [SharePointInfos-1.0.3](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/sharepointinfos/releases/tag/SharePointInfos-1.0.3) |

Prenez la version qui correspond à votre GLPI : une version prévue pour une série de GLPI ne s'installe pas sur une autre.
La version pour GLPI 10 est figée : elle ne reçoit plus de correctifs. Seules les versions pour GLPI 11 et GLPI 12 évoluent.

## Prérequis

- GLPI : la série indiquée dans le tableau des versions, avec la version de PHP qu'elle demande (extension `curl`).
- Microsoft 365 avec SharePoint Online, et une application déclarée dans Microsoft Entra avec la permission Microsoft Graph `Sites.Read.All`.
- Le serveur GLPI joint `login.microsoftonline.com` et `graph.microsoft.com` en HTTPS.

## Installation

1. Téléchargez l'archive de la version qui correspond à votre GLPI (tableau ci-dessus).
2. Décompressez-la dans le dossier `plugins` de GLPI : le dossier doit s'appeler `sharepointinfos`.
3. Dans GLPI, ouvrez **Configuration > Plugins**, cliquez sur **Installer**, puis sur **Activer**.

Pour une mise à jour, les droits et les réglages, suivez le [guide administrateur](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/sharepointinfos/src/branch/GLPI_11/docs/administrateur/index.md).

## Documentation

- [Guide utilisateur](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/sharepointinfos/src/branch/GLPI_11/docs/utilisateur/index.md) : lire l'onglet Infos Clients, comprendre ses messages
- [Guide administrateur](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/sharepointinfos/src/branch/GLPI_11/docs/administrateur/index.md) : installation, application Microsoft, liste SharePoint, configuration, droits, dépannage
- [Documentation développeur](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/sharepointinfos/src/branch/GLPI_11/docs/developpeur/index.md) : architecture, appels Microsoft Graph, données, tests

## Licence

Distribué sous licence GNU GPL v3. © JCD Groupe — Joris Reinert.
