# Fiche Technique - Application de Gestion de Seminaires

## Description du Projet
Cette application permet la gestion et la consultation de seminaires et de conferences. Elle offre aux utilisateurs la possibilite de s'inscrire a des conferences, de visualiser les details des intervenants, des salles et des horaires. Le projet est divise en deux parties distinctes : une API backend RESTful et un client frontend web.

## Architecture
Le projet repose sur une architecture client-serveur separee :
- **Backend (API)** : Developpe en PHP, il expose divers endpoints pour manipuler les donnees (seminaires, conferences, participants, inscriptions, authentification).
- **Frontend (Client Web)** : Web app developpee en PHP (architecture MVC simple), qui consomme les endpoints de l'API via des requetes cURL dans une classe dediee (`ApiClient`).

## Fonctionnalites Principales
1. **Consultation des Seminaires et Conferences** : 
   - Liste deroulante des seminaires disponibles.
   - Affichage dynamique sous forme de tableau interactif des conferences associees a un seminaire selectionne.
2. **Gestion de l'Authentification** : 
   - Inscription de nouveaux participants (nom, prenom, email, ville, profession).
   - Connexion et deconnexion avec gestion des sessions utilisateurs.
3. **Inscriptions aux Conferences** :
   - Les utilisateurs connectes peuvent s'inscrire a une conference d'un simple clic.
   - Le bouton d'inscription disparait dynamiquement pour les conferences auxquelles l'utilisateur est deja inscrit grace a la verification de son etat par l'API.
4. **Espace Personnel** :
   - Tableau de bord listant de maniere claire et detaillee toutes les inscriptions actuelles de l'utilisateur.

## Technologies Utilisees
- **Langages** : PHP 8+, HTML5, CSS natif.
- **Base de Donnees** : MySQL / MariaDB, manipulee via la bibliotheque PDO pour des requetes preparees et securisees.
- **Communication Inter-Processus** : JSON echange sur requete HTTP via cURL.
- **Serveur Web Local** : Apache (via WampServer ou equivalent).
