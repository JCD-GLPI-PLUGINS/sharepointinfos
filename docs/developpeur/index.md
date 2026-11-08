---
title: Documentation développeur
nav_order: 4
has_children: true
permalink: /developpeur/
---

# Documentation développeur

Pour qui reprend le code du plugin. Clé technique : `sharepointinfos` (dossier, table, droit) ; nom affiché :
« SharePoint Infos ».

| Page | Contenu |
|---|---|
| [Architecture](architecture.md) | Fichiers, classes, crochets GLPI, parcours d'une consultation (schéma) |
| [Données et appels Graph](donnees.md) | Table, droit, chiffrement, requêtes Microsoft Graph |
| [Tests et CI](tests.md) | Ce que vérifie la CI, le test des règles, publier une version |

## En bref

- L'onglet *Infos Clients* est un onglet de `Ticket` (`PluginSharepointinfosTicket`, enregistré par
  `Plugin::registerClass(..., ['addtabon' => 'Ticket'])`), visible avec le droit `plugin_sharepointinfos` en lecture.
- À l'affichage, `PluginSharepointinfosSharepoint` (`front/SharePointGraph.php`) obtient un jeton par *client
  credentials*, résout le site et la liste, lit les colonnes visibles, puis les lignes dont *Titre*, *Client* ou
  *Code Sage* égale le nom de l'entité.
- La configuration (une ligne) est chiffrée avec `GLPIKey` et déclarée dans le crochet `secured_fields`.
- Rien n'est écrit, ni dans SharePoint, ni dans la base de GLPI, pendant une consultation.

## Trois branches, trois versions de GLPI

| Branche | GLPI | Version | Particularités |
|---|---|---|---|
| `GLPI_10` | 10.0.x | 1.0.3 | Figée, plus de correctifs. |
| `GLPI_11` | 11.0.x | 1.1.x | Branche par défaut ; ce site est publié depuis son dossier `docs/`. Jeton CSRF dans le formulaire de configuration, `csrf_compliant`. |
| `GLPI_12` | 12.0.x | 1.2.x | Propriétés typées (`public static string $rightname`), pas de jeton CSRF (contrôle d'origine du noyau), adresses du plugin sans `Plugin::getWebDir()`. |

Toute correction se fait sur `GLPI_11` **et** `GLPI_12`.
