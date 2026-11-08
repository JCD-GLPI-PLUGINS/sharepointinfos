---
title: Guide administrateur
nav_order: 3
has_children: true
permalink: /administrateur/
---

# Guide administrateur

Ce guide s'adresse à la personne qui **installe** et **règle** SharePoint Infos. Il suppose de connaître GLPI
(profils, entités) et d'avoir accès au centre d'administration Microsoft Entra de votre société, ou à quelqu'un qui
l'a.

## Mise en route, dans l'ordre

| Étape | Où | Détail |
|---|---|---|
| 1. Installer et activer le plugin | Configuration → Plugins | [Installation](installation.md) |
| 2. Déclarer l'application qui lira SharePoint | Centre d'administration Microsoft Entra | [Configuration](configuration.md) |
| 3. Préparer la liste : une ligne par client, au nom de l'entité GLPI | SharePoint | [Configuration](configuration.md) |
| 4. Saisir la connexion et tester | Configuration → Générale → onglet *SharePoint Infos* | [Configuration](configuration.md) |
| 5. Donner le droit de lecture aux profils concernés | Administration → Profils → onglet *SharePoint Infos* | [Configuration](configuration.md) |

## Les pages de ce guide

- [Installation et mise à jour](installation.md)
- [Configuration du plugin](configuration.md)
- [Dépannage](depannage.md)
