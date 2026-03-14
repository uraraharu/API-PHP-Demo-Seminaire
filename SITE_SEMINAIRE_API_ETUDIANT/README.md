# Guide d'Installation - Application de Gestion de Seminaires

Ce guide vous aidera a configurer et lancer le projet localement sur une machine Windows via WampServer (ou un equivalent logiciel comme XAMPP).

## Pre-requis
- WampServer ou XAMPP installe sur votre machine avec PHP 8 et MySQL/MariaDB.

## Etape 1 : Configuration de la Base de Donnees
1. Lancez WampServer et assurez-vous que les services Apache et MySQL sont au vert (actifs).
2. Ouvrez phpMyAdmin (par defaut accessible via : `http://localhost/phpmyadmin`).
3. Creez manuellement une nouvelle base de donnees nommee exactement : `seminaire`.
4. Importez le fichier SQL presentement localise a la racine du projet (`seminaire.sql`) au sein de cette base de donnees.

## Etape 2 : Deploiement de l'API Centrale (Backend)
1. Placez le dossier backend intitule `API` au sein du repertoire de distribution web de votre serveur local (par exemple : `C:\wamp64\www\API`).
2. Ouvrez le fichier de configuration de l'API : `C:\wamp64\www\API\config\database.php`.
3. Assurez-vous que les constantes de connexion correspondent a votre base de donnees locale :
   - `host` : `localhost`
   - `db_name` : `seminaire`
   - `username` : `root` (votre nom d'utilisateur MySQL)
   - `password` : ` ` (votre mot de passe, communement vide par defaut sous WampServer Windows)

## Etape 3 : Deploiement du Client Web (Frontend)
1. Placez le dossier principal du client web (`SITE_SEMINAIRE_API_ETUDIANT`) sous la racine de votre environnement local (par exemple : `C:\wamp64\www\SITE_SEMINAIRE_API_ETUDIANT`).
2. Ouvrez le fichier contenant le chargeur de connexion API : `C:\wamp64\www\SITE_SEMINAIRE_API_ETUDIANT\app\ApiClient.php`.
3. Verifiez que l'URL racine (`baseUrl`) pointe directement et adequatement vers le composant API deployee precedemment. Par defaut, cela donne : 
   `private $baseUrl = "http://localhost/API/api.php?endpoint=";`

## Etape 4 : Utilisation
1. Ouvrez votre navigateur web favori (Chrome, Firefox, Edge).
2. Naviguez vers l'application cliente par le biais de l'adresse suivante : `http://localhost/SITE_SEMINAIRE_API_ETUDIANT/`
3. Le projet devrait se lancer avec succes. Vous pouvez des lors creer votre profil pour vous inscrire aux conferences.
