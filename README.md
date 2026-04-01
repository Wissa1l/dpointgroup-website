# dp

Projet web PHP/HTML pour DpointGroup.

## Contenu

- page d'accueil `index.php`
- inscription et connexion utilisateur
- connexion admin et tableau de bord
- formulaire de contact
- pages de services statiques

## Prerequis

- PHP
- MySQL
- serveur local type XAMPP, WAMP ou Laragon

## Base de donnees attendue

Le projet utilise au moins :

- une base `sign_up`
- une table `usersign`
- une table `orders`
- une base `Mycontactdata`
- une table `visitorinfo`

## Lancement

1. Placer le projet dans le dossier web de votre serveur local.
2. Configurer MySQL avec les bases et tables necessaires.
3. Verifier les identifiants dans `database.php` et `userinformation.php`.
4. Ouvrir `index.php` dans le navigateur.

## Note

L'acces admin est actuellement limite a l'email defini dans `adminlogin.php`.
