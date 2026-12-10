---
title: Configuration du plugin
parent: Guide administrateur
nav_order: 2
---

# Configuration du plugin

La configuration tient en trois morceaux : une **application** Microsoft qui a le droit de lire SharePoint, une
**liste** rangée au nom des entités GLPI, et la **page de configuration** du plugin qui relie les deux.

## 1. L'application Microsoft

Le plugin se connecte à Microsoft Graph en son nom propre, sans compte utilisateur (*client credentials*). Dans le
**centre d'administration Microsoft Entra** :

1. **Applications → Inscriptions d'applications → Nouvelle inscription** : un nom parlant (par exemple
   *GLPI SharePoint Infos*), *Comptes dans cet annuaire organisationnel uniquement*, sans adresse de redirection.
2. Sur la page de l'application, notez l'**ID d'application (client)** et l'**ID de l'annuaire (locataire)**.
3. **Certificats et secrets → Nouveau secret client** : copiez tout de suite la **Valeur** (pas l'*ID du secret*),
   elle ne se réaffiche plus. Notez sa **date d'expiration** : le jour venu, l'onglet affichera *AUTH_FAILED* jusqu'à
   ce qu'un nouveau secret soit saisi.
4. **Autorisations de l'API → Ajouter une autorisation → Microsoft Graph → Autorisations d'application** :
   `Sites.Read.All`, puis **Accorder un consentement d'administrateur**.

Le plugin ne fait que lire. Si votre politique de sécurité l'exige, l'autorisation `Sites.Selected` avec un accès en
**lecture** donné à ce seul site suffit aussi.

## 2. La liste SharePoint

L'onglet cherche le **nom de l'entité GLPI** du ticket (nom court, pas le chemin complet) dans trois colonnes de la
liste, à l'identique :

| Colonne (nom affiché) | Si elle n'existe pas |
|---|---|
| **Titre** | Toujours présente dans une liste SharePoint. |
| **Client** | Remplacée par *Titre*. |
| **Code Sage** | Remplacée par la colonne interne `field_1`. |

Il suffit donc que l'une des trois porte exactement le nom de l'entité. Les autres colonnes forment la fiche :

- toutes les colonnes visibles sont affichées, *Client* en premier, puis dans l'ordre de la liste ;
- ne sont jamais affichées : *Titre*, les colonnes masquées et les colonnes techniques de SharePoint (identifiant,
  dates, auteurs, pièces jointes, étiquettes de conformité…). Pour retirer une colonne de l'onglet, masquez-la dans
  SharePoint ;
- les valeurs qui contiennent *configur…*, *compatib…* ou *inconn…* s'affichent en pastilles verte, bleue ou grise ;
  les adresses web deviennent des liens.

Au-delà de **5 000 lignes**, SharePoint refuse les recherches sur des colonnes non indexées : indexez *Titre*,
*Client* et *Code Sage* (**Paramètres de la liste → Colonnes indexées**).

## 3. La page de configuration

**Configuration → Générale → onglet SharePoint Infos**, ou **Configuration → Plugins → SharePoint Infos**. Il faut le
droit *Configuration : mettre à jour* de GLPI ; GLPI 12 redemande en plus votre mot de passe (*Zone sensible*).

Les champs sont dans la carte **Connexion SharePoint (API Graph)**. Le secret enregistré est masqué. Pour le changer, cliquez sur **Modifier ou effacer le secret**, saisissez le nouveau secret, puis cliquez sur **Sauvegarder**. Pour le retirer, laissez le champ vide après avoir autorisé sa modification.

![La connexion SharePoint, avec des valeurs fictives](../images/config.png)

| Champ | Ce qu'il contient | Exemple |
|---|---|---|
| **Tenant ID** | L'ID de l'annuaire (locataire) Microsoft Entra. | `0a1b2c3d-…` |
| **Client ID** | L'ID d'application (client). | `9f8e7d6c-…` |
| **Client Secret** | La *Valeur* du secret client. Masquée à l'écran ; enregistrer la page sans y toucher la conserve. | — |
| **Nom d'hôte SharePoint** | Le nom d'hôte seul, sans `https://`. | `votreentreprise.sharepoint.com` |
| **Chemin du Site** | Ce qui suit le nom d'hôte dans l'adresse du site, en commençant par `/`. | `/sites/clients` |
| **Nom de la Liste SharePoint** | Le nom de la liste tel qu'il s'affiche dans SharePoint. Faute de nom exact, le plugin prend la première liste dont le nom contient ce texte. | `Clients` |
| **Lien de redirection vers la liste** | L'adresse de la liste ouverte dans le navigateur. Le bouton *Voir sur SharePoint* y ajoute une recherche sur le nom de l'entité. Vide : pas de bouton. | `https://votreentreprise.sharepoint.com/sites/clients/Lists/Clients/AllItems.aspx` |

Cliquez sur **Sauvegarder**. Les sept valeurs sont chiffrées dans la base avec la clé de GLPI (voir
[Installation](installation.md)).

## 4. Tester la connexion

Le bouton **Statut de connexion SharePoint** ouvre le résultat de quatre vérifications, faites avec les valeurs
**enregistrées** au moment où la page s'est affichée : enregistrez d'abord, puis ouvrez le statut.

![Le statut de connexion, ici sans configuration](../images/test_connexion.png)

| Ligne | Vérifie que… |
|---|---|
| **Token d'accès** | Microsoft délivre un jeton à l'application (Tenant ID, Client ID et secret justes, secret non expiré). |
| **Site ID** | Le site *Nom d'hôte + Chemin du Site* existe et l'application peut le lire. |
| **Accès à la Liste SharePoint** | La liste est trouvée sur ce site. |
| **Microsoft Graph Query** | Une ligne de la liste peut être lue. |

Une ligne en échec rend les suivantes *Non testé*. Le [Dépannage](depannage.md) donne la cause la plus probable de
chaque échec.

## 5. Les droits

**Administration → Profils → (le profil) → onglet SharePoint Infos** : cochez **Lecture** en face de *Affichage des
informations clients*, puis **Sauvegarder**.

![Le droit du plugin dans un profil](../images/droits.png)

Sans ce droit, l'onglet *Infos Clients* n'apparaît pas dans les tickets. Le profil de la personne qui a installé le
plugin l'a d'office. Les utilisateurs déjà connectés voient le changement après avoir changé de profil ou s'être
reconnectés.
