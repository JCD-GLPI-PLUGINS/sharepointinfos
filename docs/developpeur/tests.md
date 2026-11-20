---
title: Tests et CI
parent: Documentation développeur
nav_order: 3
---

# Tests et CI

Le workflow `.github/workflows/ci.yml` tourne à chaque poussée sur la branche (`GLPI_11` ou `GLPI_12`), sur les
demandes de fusion, et à la demande (*workflow_dispatch*).

| Tâche | Ce qu'elle vérifie |
|---|---|
| **Syntaxe** | `php -l` sur chaque fichier, PHP 8.2 à 8.5 (GLPI 11) ou 8.3 à 8.5 (GLPI 12). |
| **GLPI — installation** | Vrai GLPI (11.0.12 ou 12.0.1) sur MariaDB, plugin installé et activé. |
| **GLPI — mise à jour** | Même chose en partant de la dernière release de la branche, puis `plugin:install --force`. |
| **Chargement des classes** | `.github/ci/load_classes.php`. |
| **Parcours des pages** | `.github/ci/smoke.py` : pages de GLPI et du plugin ; échoue sur une erreur 500 ou une ligne nouvelle dans `php-errors.log`. Sans SharePoint, l'onglet du ticket y affiche *AUTH_FAILED*, ce qui est attendu. |
| **Règles du plugin** | `.github/ci/test_regles.php` (ci-dessous). |

## Le test des règles

Aucun appel réseau : la classe Graph est interrogée par une sous-classe qui note les adresses au lieu de les appeler.

| Règle | Contrôle |
|---|---|
| Bouton *Voir sur SharePoint* | Nom de l'entité encodé, adresse échappée, pas de bouton sans lien. |
| Filtres Graph | Apostrophes doublées dans le filtre de la liste (`Clients d'Alsace`) et dans celui des lignes (`L'Atelier`). |
| Crochets | Chaque `[classe, méthode]` de `setup.php` vise une méthode qui existe. |
| Configuration | Secret affiché en champ mot de passe ; aucun vrai nom d'hôte SharePoint dans les exemples. |
| Divers | Lien du plugin vers la documentation, borne minimale de GLPI dans la série de la branche, messages du test de connexion au vouvoiement. |

Le reste se vérifie à la main sur le GLPI 12 de test : onglet sans configuration (*AUTH_FAILED*), page de
configuration, statut de connexion, droit du profil. Une vraie liste SharePoint ne se teste que sur l'instance de
production, en lecture.

## Avant de pousser

- `php -l` sur les fichiers touchés ;
- les fichiers sont en LF : contrôler avec `git ls-files --eol` ;
- appliquer d'abord sur `GLPI_12`, puis sur `GLPI_11`.

## Publier une version

1. Monter `PLUGIN_SHAREPOINTINFOS_VERSION` dans `setup.php`.
2. Si la base change : compléter `PluginSharepointinfosConfig::install()` sans recréer la table (une installation
   existante passe par la même méthode).
3. Pousser, attendre la CI verte, créer la release (`sharepointinfos-x.y.z_glpi11` et `sharepointinfos-x.y.z_glpi12`, même numéro sur les deux branches).
