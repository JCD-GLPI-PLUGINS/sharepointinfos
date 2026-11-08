---
title: Lire l'onglet Infos Clients
parent: Guide utilisateur
nav_order: 1
---

# Lire l'onglet Infos Clients

Ouvrez un ticket, puis l'onglet **Infos Clients** (icône de partage) dans la colonne des onglets.

## Ce que l'onglet cherche

L'onglet prend le **nom de l'entité du ticket** : son nom court, tel qu'il s'affiche dans la liste des entités, pas
le chemin complet *Entité racine > …*. Il cherche ce nom, à l'identique, dans trois colonnes de la liste SharePoint :
**Titre**, **Client** et **Code Sage**. Chaque ligne où l'une des trois colonnes porte ce nom est affichée.

La recherche se fait à chaque ouverture de l'onglet : une modification faite dans SharePoint se voit en rechargeant
la page.

## Ce qui s'affiche

Une **fiche par ligne trouvée** : un tableau à deux colonnes, le nom de la colonne SharePoint à gauche, la valeur à
droite. La colonne *Client* vient en premier, les autres suivent l'ordre de la liste.

Exemple fictif, pour l'entité *MAIRIEEXEMPLE* :

| Colonne de la liste | Ce que montre l'onglet |
|---|---|
| Client | MAIRIEEXEMPLE |
| Code Sage | MAIRIEEX01 |
| Sauvegarde | pastille verte *Configurée* |
| Messagerie | pastille bleue *Compatible* |
| Antivirus | pastille grise *Inconnu* |
| Portail du client | lien cliquable, ouvert dans un nouvel onglet |
| Remarques | `-` (colonne vide) |

Les règles d'affichage :

- **colonne vide** : un tiret gris ;
- **adresse web** : un lien cliquable, ouvert dans un nouvel onglet du navigateur ;
- **colonne à plusieurs valeurs** : une liste à puces, ou une liste de liens si ce sont toutes des adresses ;
- **pastilles de couleur** : une valeur qui contient *configur…* (*Configuré*, *Configurée*…) s'affiche en vert,
  *compatib…* en bleu, *inconn…* en gris.

Ne s'affichent pas : la colonne *Titre*, les colonnes masquées dans SharePoint et les colonnes techniques de
SharePoint (identifiant, dates de création et de modification, auteurs, pièces jointes, étiquettes de conformité…).

## Le bouton « Voir sur SharePoint »

Sous les fiches, le bouton **Voir sur SharePoint** ouvre la liste dans SharePoint, dans un nouvel onglet, avec une
recherche sur le nom de l'entité. C'est par là qu'on **modifie** une fiche : l'onglet de GLPI ne fait que lire.

Il faut un compte Microsoft 365 qui a accès à la liste. Le bouton n'apparaît pas tant que l'administrateur n'a pas
renseigné le lien de la liste.

## Les messages de l'onglet

![L'onglet quand la connexion à SharePoint échoue](../images/onglet_erreur.png)

| Message | Ce qu'il veut dire | Que faire |
|---|---|---|
| *Informations SharePoint indisponibles (AUTH_FAILED) : vérifier la configuration du plugin.* | GLPI n'a pas pu se connecter à SharePoint. Le code entre parenthèses dit à quelle étape. | Prévenez l'administrateur, en lui donnant le code. Les codes sont expliqués dans le [Dépannage](../administrateur/depannage.md). |
| *Aucune information trouvée pour cette entité* | La connexion marche, mais aucune ligne de la liste ne porte le nom de l'entité dans *Titre*, *Client* ou *Code Sage*. | Vérifiez l'orthographe du client dans la liste (ou demandez à la personne qui la tient). |
| *Entité non trouvée* | L'entité du ticket n'existe plus dans GLPI. | Prévenez l'administrateur. |
