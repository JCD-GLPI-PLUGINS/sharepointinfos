---
title: Dépannage
parent: Guide administrateur
nav_order: 3
---

# Dépannage

Premier réflexe : **Configuration → Générale → onglet SharePoint Infos → Statut de connexion SharePoint**. La
première ligne en échec désigne l'étape qui bloque.

## Les codes de l'onglet

L'onglet d'un ticket affiche *Informations SharePoint indisponibles (CODE) : vérifier la configuration du plugin.*
Le code dit où la consultation s'est arrêtée.

| Code | Étape | Causes probables |
|---|---|---|
| `AUTH_FAILED` | Jeton de l'application | Tenant ID, Client ID ou secret faux ; **secret expiré** ; *ID du secret* saisi à la place de sa *Valeur* ; serveur GLPI qui ne joint pas `login.microsoftonline.com` (pare-feu, proxy) ; configuration vide. |
| `SITE_URL_INVALID` | Adresse du site | Nom d'hôte vide ou saisi avec `https://`, chemin qui ne commence pas par `/`. |
| `SITE_NOT_FOUND` | Site | Chemin du site faux, ou autorisation `Sites.Read.All` sans **consentement d'administrateur** (ou, avec `Sites.Selected`, accès au site non donné). |
| `LIST_NOT_FOUND` | Liste | Aucune liste du site ne porte ce nom, ni ne le contient. |
| `COLUMNS_ERROR` | Colonnes | Les colonnes de la liste ne se lisent pas : droits de l'application. |
| `NO_COLUMNS_AFTER_EXCLUDE` | Colonnes | Toutes les colonnes sont masquées ou techniques : rien à afficher. |
| `NO_DATA` | Lignes | La recherche est refusée : le plus souvent une liste de plus de 5 000 lignes dont *Titre*, *Client* et *Code Sage* ne sont pas indexées. |

## « Aucune information trouvée pour cette entité »

La connexion fonctionne, mais aucune ligne ne porte le nom de l'entité dans *Titre*, *Client* ou *Code Sage*.
Comparez le nom **court** de l'entité dans GLPI (**Administration → Entités**) avec la liste : espaces, tirets et
abréviations comptent.

## L'onglet Infos Clients n'apparaît pas

- Le profil n'a pas le droit *Affichage des informations clients* (voir [Configuration](configuration.md)) ; après
  l'avoir donné, l'utilisateur change de profil ou se reconnecte.
- Le plugin est *À mettre à jour* ou désactivé dans **Configuration → Plugins**.

## Le bouton « Voir sur SharePoint » manque

Le champ **Lien de redirection vers la liste** est vide. Il n'apparaît pas non plus quand l'onglet affiche un message
d'erreur ou *Aucune information trouvée*.

## « Valeur enregistrée illisible » sous un champ

La clé de chiffrement de GLPI a changé sans la commande `security:change_key`, ou a été perdue. Ressaisissez la
valeur et enregistrez ; tant que le champ reste vide, l'ancienne valeur est gardée (voir
[Installation](installation.md)).

## L'onglet est lent

Chaque ouverture fait cinq appels à Microsoft : jeton, site, liste, colonnes, lignes. Chaque appel attend au plus
5 secondes la connexion et 30 secondes la réponse. Un onglet très lent vient en général du réseau du serveur GLPI
(proxy, résolution DNS).

## Journaux

| Fichier | Contenu |
|---|---|
| `files/_log/php-errors.log` | Erreurs PHP de GLPI et des plugins. |
| `files/_log/plugin-sharepointinfos.log` | Valeurs de configuration illisibles, relevées pendant une mise à jour du plugin. |
