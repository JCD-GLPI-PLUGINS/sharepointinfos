---
title: Accueil
nav_order: 1
permalink: /
---

# SharePoint Infos

SharePoint Infos est un plugin pour GLPI qui affiche **dans le ticket** la fiche du client tenue dans une **liste
SharePoint**. Un onglet *Infos Clients* retrouve dans la liste la ligne qui porte le nom de l'entité du ticket, et
en montre les colonnes : contacts, matériel, contrats, liens utiles… selon ce que contient votre liste. Le technicien
consulte ces informations de référence sans quitter GLPI.

Le plugin lit la liste par **Microsoft Graph**, avec une application déclarée dans Microsoft Entra. Il ne modifie
jamais la liste.

## Par où commencer ?

| Vous êtes… | Lisez | Ce que vous y trouverez |
|---|---|---|
| **Utilisateur** : technicien, responsable | [Guide utilisateur](utilisateur/index.md) | Lire l'onglet *Infos Clients*, comprendre ses messages |
| **Administrateur** : vous installez et réglez le plugin | [Guide administrateur](administrateur/index.md) | Installation, application Microsoft, configuration, droits, dépannage |
| **Développeur** : vous reprenez le code | [Documentation développeur](developpeur/index.md) | Architecture, appels Microsoft Graph, données, tests |

## Le parcours d'une consultation, en une image

```mermaid
flowchart LR
    A["Ticket :<br/>onglet Infos Clients"] --> B["Nom de l'entité<br/>du ticket"]
    B --> C["Microsoft Graph<br/>(jeton de l'application)"]
    C --> D["Liste SharePoint :<br/>Titre, Client ou Code Sage<br/>égal au nom de l'entité"]
    D --> E["Fiche du client<br/>dans l'onglet"]
    E --> F["Bouton<br/>Voir sur SharePoint"]
```

## Versions

| GLPI | Version du plugin | Branche |
|---|---|---|
| GLPI 10.0.x | 1.0.3 (figée, sans correctifs) | `GLPI_10` |
| GLPI 11.0.x | 1.1.3 | `GLPI_11` |
| GLPI 12.0.x | 1.2.1 | `GLPI_12` |

Les écrans sont les mêmes dans GLPI 11 et GLPI 12. Les captures de cette documentation viennent d'une instance de
test, **sans liste SharePoint réelle** : les valeurs des champs sont fictives, et la fiche d'un client est décrite
par un exemple fictif plutôt que montrée.
