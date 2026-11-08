---
title: Données et appels Graph
parent: Documentation développeur
nav_order: 2
---

# Données et appels Graph

## Table

`glpi_plugin_sharepointinfos_configs`, une seule ligne (`id` = 1) :

| Colonne | Contenu (chiffré) |
|---|---|
| `TenantID` | ID de l'annuaire Microsoft Entra |
| `ClientID` | ID d'application |
| `ClientSecret` | Valeur du secret client |
| `Hostname` | Nom d'hôte SharePoint (`votreentreprise.sharepoint.com`) |
| `SitePath` | Chemin du site (`/sites/clients`) |
| `ListDisplayName` | Nom affiché de la liste |
| `Link` | Adresse de la liste pour le bouton *Voir sur SharePoint* |

Toutes les colonnes sont des `TEXT` chiffrés par `GLPIKey::encrypt()`. `PluginSharepointinfosCrypto::decrypt()` lit
aussi les anciens formats du plugin (sodium et OpenSSL, avec une clé propre au plugin) ; `migrateEncryptedFields()`
les réécrit au format de GLPI pendant une mise à jour. `valueToSave()` n'écrase pas une valeur illisible par un champ laissé vide, et
n'enregistre rien en clair si la clé de GLPI est illisible.

Rien d'autre n'est stocké : les fiches ne sont jamais recopiées dans GLPI.

## Droit

| Droit | Valeurs | Effet |
|---|---|---|
| `plugin_sharepointinfos` | `READ` | Onglet *Infos Clients* visible dans les tickets. |

Donné à l'installation au profil courant (`createFirstAccess`), retiré de tous les profils à la désinstallation. La
configuration, elle, demande le droit `config` de GLPI en mise à jour.

## Appels Microsoft Graph

| Étape | Requête | Code d'erreur |
|---|---|---|
| Jeton | `POST https://login.microsoftonline.com/{tenant}/oauth2/v2.0/token`, `grant_type=client_credentials`, `scope=https://graph.microsoft.com/.default` | `AUTH_FAILED` |
| Site | `GET /v1.0/sites/{hôte}:{chemin}` | `SITE_URL_INVALID`, `SITE_NOT_FOUND` |
| Liste | `GET /sites/{site}/lists?$filter=displayName eq '{nom}'`, à défaut les 500 premières listes filtrées sur « contient » | `LIST_NOT_FOUND` |
| Colonnes | `GET /lists/{liste}/columns?$top=500`, sans les colonnes masquées, du groupe `_Hidden` ou exclues | `COLUMNS_ERROR`, `NO_COLUMNS_AFTER_EXCLUDE` |
| Lignes | `GET /lists/{liste}/items?$top=500&$expand=fields($select=…)&$filter=fields/Title eq '…' or fields/{Client} eq '…' or fields/{Code Sage} eq '…'` | `NO_DATA` |

Les apostrophes du nom de la liste et du nom de l'entité sont doublées dans les filtres OData. La requête des lignes
envoie `Prefer: HonorNonIndexedQueriesWarningMayFailRandomly` : sur une liste de plus de 5 000 lignes, les colonnes
filtrées doivent être indexées. Délais : 5 secondes pour se connecter, 30 secondes par réponse.

Les noms internes de *Client* et *Code Sage* sont retrouvés par leur nom affiché (`findInternalByDisplayName`), avec
`Title` et `field_1` en repli. Les colonnes exclues par leur nom affiché (`$excludeDisplays`) ou leur nom interne
(`$excludeInternals`) sont listées en tête de `front/SharePointGraph.php`.
