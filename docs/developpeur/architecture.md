---
title: Architecture
parent: Documentation développeur
nav_order: 1
---

# Architecture

## Les fichiers

| Fichier | Rôle |
|---|---|
| `setup.php` | Version, bornes GLPI, crochets (`plugin_init_sharepointinfos`). |
| `hook.php` | Installation (droit du profil courant, table de configuration) et désinstallation. |
| `inc/ticket.class.php` | `PluginSharepointinfosTicket` : l'onglet *Infos Clients* et la mise en forme des valeurs. |
| `front/SharePointGraph.php` | `PluginSharepointinfosSharepoint` : client Microsoft Graph (jeton, site, liste, colonnes, lignes) et test de connexion. |
| `inc/config.class.php` | `PluginSharepointinfosConfig` : onglet de configuration, fenêtre de statut, installation de la table, migration des secrets. |
| `inc/crypto.class.php` | `PluginSharepointinfosCrypto` : chiffrement par `GLPIKey`, lecture de l'ancien format, valeur à enregistrer. |
| `inc/profile.class.php` | `PluginSharepointinfosProfile` : droit `plugin_sharepointinfos`, onglet dans les profils. |
| `front/config.form.php` | Enregistrement de la configuration (droit `config` en mise à jour), puis retour à l'onglet. |

## Crochets GLPI

| Crochet | Valeur | Effet |
|---|---|---|
| `change_profile` | `PluginSharepointinfosProfile::initProfile` | Recharge le droit du plugin dans la session au changement de profil. |
| `secured_fields` | Les sept colonnes de `glpi_plugin_sharepointinfos_configs` | `security:change_key` rechiffre aussi ces valeurs. |
| `config_page` | `front/config.form.php?forcetab=PluginSharepointinfosConfig$1` | Lien *Configurer* de la liste des plugins. |
| `registerClass` | `Ticket`, `Profile`, `Config` (`addtabon`) | Onglets *Infos Clients*, *SharePoint Infos* (profil), *SharePoint Infos* (configuration). |

## Le parcours d'une consultation

```mermaid
sequenceDiagram
    participant T as Technicien
    participant G as GLPI (onglet Infos Clients)
    participant E as login.microsoftonline.com
    participant M as graph.microsoft.com
    T->>G: ouvre l'onglet du ticket
    G->>G: nom de l'entité du ticket
    G->>E: jeton (client_credentials)
    E-->>G: access_token
    G->>M: GET /sites/{hôte}:{chemin}
    G->>M: GET /sites/{site}/lists?$filter=displayName eq '…'
    G->>M: GET /lists/{liste}/columns
    G->>M: GET /lists/{liste}/items?$expand=fields&$filter=Titre, Client ou Code Sage eq '…'
    M-->>G: lignes
    G-->>T: une fiche par ligne, bouton Voir sur SharePoint
```

Le résultat est gardé le temps de la requête (cache statique par nom d'entité) : un deuxième affichage dans la même
page ne rappelle pas Microsoft. Une étape en échec renvoie `['error' => CODE]` ; l'onglet affiche alors le message
*Informations SharePoint indisponibles (CODE)* au lieu de la fiche.

## Mise en forme des valeurs

`showForTicket()` échappe chaque nom de colonne et chaque valeur. Une valeur tableau devient une liste (de liens si
toutes sont des adresses), une adresse un lien `target="_blank"`, une valeur vide un tiret, et les valeurs qui
contiennent `configur`, `compatib` ou `inconn` une pastille de couleur. L'adresse du bouton *Voir sur SharePoint* est
le lien configuré suivi de `?q=` (ou `&q=`) et du nom de l'entité encodé, le tout échappé ; sans lien, pas de bouton.
