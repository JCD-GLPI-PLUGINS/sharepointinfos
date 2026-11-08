---
title: Questions fréquentes
parent: Guide utilisateur
nav_order: 2
---

# Questions fréquentes

## Je ne vois pas l'onglet Infos Clients

Votre profil n'a pas le droit *Affichage des informations clients*. Demandez-le à l'administrateur. Une fois le droit
donné, changez de profil ou reconnectez-vous pour le voir.

## Puis-je modifier une fiche depuis GLPI ?

Non. L'onglet lit la liste sans jamais l'écrire. Pour corriger une fiche, ouvrez-la avec **Voir sur SharePoint**.

## Les informations sont-elles à jour ?

Oui : la liste est lue à chaque ouverture de l'onglet. Rien n'est recopié dans GLPI.

## L'onglet met du temps à s'afficher

À chaque ouverture, GLPI interroge Microsoft plusieurs fois (connexion, site, liste, colonnes, lignes). Quelques
secondes sont normales. Si Microsoft ne répond pas, l'onglet abandonne au bout de 30 secondes par appel et affiche un
message *Informations SharePoint indisponibles*.

## Deux fiches s'affichent pour le même client

Deux lignes de la liste portent le nom de l'entité (en *Titre*, *Client* ou *Code Sage*). L'onglet les montre toutes
les deux : c'est à corriger dans la liste.

## Le client voit-il ces informations ?

Non, sauf si son profil a reçu le droit *Affichage des informations clients*. Les profils de l'interface simplifiée
ne l'ont pas par défaut.
