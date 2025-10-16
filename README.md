# Plateforme de Gestion de Bibliothèque

Une plateforme web moderne et responsive pour la gestion complète d'une bibliothèque locale. Permet de gérer les livres, membres, personnel et prêts avec une interface utilisateur intuitive.

## Fonctionnalités

### Gestion des Livres
- Ajouter, modifier, supprimer des livres
- Champs : titre, auteur, catégorie, ISBN, nombre d'exemplaires, image de couverture
- Recherche par titre, auteur ou catégorie

### Gestion des Membres
- Ajouter, modifier, supprimer des membres
- Champs : nom, prénom, email, téléphone

### Gestion du Personnel
- Ajouter, modifier, supprimer du personnel
- Champs : nom, prénom, poste, email

### Gestion des Prêts
- Enregistrer et gérer les prêts de livres
- Champs : membre, livre, date de prêt, date de retour prévue, date de retour réelle
- Suivi des retours

### Interface Administrateur
- Tableau de bord avec statistiques
- Navigation sidebar moderne
- Design responsive avec Bootstrap 5
- Animations et interactions JavaScript
- Authentification sécurisée

## Structure du Projet

```
Bibliotheque/
├── admin/
│   ├── dashboard.php          # Tableau de bord admin
│   ├── livres.php             # Gestion des livres
│   ├── membres.php            # Gestion des membres
│   ├── personnel.php          # Gestion du personnel
│   ├── prets.php              # Gestion des prêts
│   ├── livres_modern.php      # Version moderne (backup)
│   ├── membres_modern.php     # Version moderne (backup)
│   ├── personnel_modern.php   # Version moderne (backup)
│   └── prets_modern.php       # Version moderne (backup)
├── assets/
│   ├── css/
│   │   └── style.css          # Styles personnalisés
│   └── js/
│       └── script.js          # Scripts JavaScript
├── includes/
│   ├── auth.php               # Fonctions d'authentification
│   ├── db.php                 # Connexion à la base de données
│   └── functions.php          # Fonctions utilitaires
├── sql/
│   └── schema.sql             # Schéma de la base de données
├── index.php                  # Page d'accueil
├── login.php                  # Page de connexion
├── logout.php                 # Déconnexion
├── install.php                # Script d'installation
├── README.md                  # Documentation
└── TODO.md                    # Liste des tâches
```

## Installation

### Prérequis
- Serveur web (Apache recommandé)
- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- XAMPP (recommandé pour développement local)

### Étapes d'Installation

1. **Téléchargement et Placement des Fichiers**
   - Copier tous les fichiers dans le dossier `htdocs` de XAMPP (ex: `C:\xampp\htdocs\Bibliotheque`).

2. **Démarrage des Services**
   - Ouvrir le panneau de contrôle XAMPP
   - Démarrer Apache et MySQL

3. **Configuration de la Base de Données**
   - Dans un navigateur, accéder à `http://localhost/Bibliotheque/install.php`
   - Remplir le formulaire d'installation :
     - Hôte DB : généralement `localhost`
     - Utilisateur DB : généralement `root`
     - Mot de passe DB : vide par défaut sous XAMPP
     - Nom de la base : `bibliotheque` par défaut
     - Nom d'utilisateur admin, email et mot de passe
   - Cliquer sur "Installer"
   - Le script créera automatiquement :
     - La base de données
     - Les tables (livres, membres, personnel, prets, auteurs, categories, admins)
     - Un compte administrateur
     - Le fichier `config.php` avec les paramètres de connexion

4. **Sécurisation Post-Installation**
   - Supprimer ou renommer `install.php` pour éviter toute réinstallation non autorisée
   - Vérifier les permissions des fichiers (surtout `config.php`)

## Utilisation

### Connexion
- Accéder à `http://localhost/Bibliotheque/`
- Se connecter avec les identifiants admin créés lors de l'installation

### Navigation
- **Tableau de Bord** : Vue d'ensemble avec statistiques
- **Livres** : Gestion complète du catalogue
- **Membres** : Gestion des utilisateurs de la bibliothèque
- **Personnel** : Gestion des employés
- **Prêts** : Gestion des emprunts et retours

### Fonctionnalités Clés
- Interface responsive adaptée mobiles/tablettes
- Animations fluides et interactions utilisateur
- Validation côté client et serveur
- Messages de feedback pour les actions
- Recherche et filtrage dans les listes

## Sécurité

### Mesures Implémentées
- **Hashage des mots de passe** : Utilisation de `password_hash()` avec BCRYPT
- **Sessions PHP** : Gestion sécurisée des sessions utilisateur
- **Protection CSRF** : Tokens pour les formulaires sensibles
- **Sanitisation des entrées** : Nettoyage des données utilisateur
- **Préparation des requêtes** : Utilisation de PDO prepared statements
- **Validation côté serveur** : Vérification des données avant traitement

### Recommandations
- Changer régulièrement les mots de passe admin
- Utiliser HTTPS en production
- Mettre à jour régulièrement PHP et MySQL
- Sauvegarder régulièrement la base de données

## Développement

### Technologies Utilisées
- **Front-end** :
  - HTML5
  - CSS3 avec Bootstrap 5.3.0
  - JavaScript vanilla (ES6+)
  - Bootstrap Icons 1.10.5

- **Back-end** :
  - PHP 7.4+ (natif, sans framework)
  - PDO pour l'accès à la base de données
  - Sessions PHP pour l'authentification

- **Base de Données** :
  - MySQL 5.7+
  - Schéma relationnel avec clés étrangères
  - Tables : livres, membres, personnel, prets, auteurs, categories, admins

### Architecture
- **MVC-like** : Séparation logique des préoccupations
- **Modulaire** : Fonctions réutilisables dans `includes/`
- **Responsive** : Design adaptatif avec Bootstrap
- **Sécurisé** : Validation et sanitisation à chaque couche

### Scripts et Styles
- `assets/css/style.css` : Styles personnalisés et responsive
- `assets/js/script.js` : Interactions, animations et validations client
- Animations CSS pour une expérience utilisateur fluide
- Tooltips Bootstrap pour l'aide contextuelle

## Base de Données

### Tables Principales
- `admins` : Comptes administrateurs
- `livres` : Catalogue des livres
- `membres` : Utilisateurs de la bibliothèque
- `personnel` : Employés de la bibliothèque
- `prets` : Historique des emprunts
- `auteurs` : Liste des auteurs
- `categories` : Catégories de livres

### Relations
- Un livre appartient à un auteur et une catégorie
- Un prêt lie un membre à un livre
- Relations many-to-one et one-to-many appropriées

## Déploiement en Production

1. Configurer un serveur web (Apache/Nginx)
2. Installer PHP et MySQL
3. Créer la base de données via `sql/schema.sql`
4. Configurer `config.php` avec les paramètres de production
5. Déployer les fichiers
6. Configurer HTTPS
7. Optimiser les permissions des fichiers

## Contribution

Pour contribuer au projet :
1. Forker le repository
2. Créer une branche feature
3. Commiter les changements
4. Pousser vers la branche
5. Créer une Pull Request

## Support et Maintenance

### Dépannage Courant
- **Erreur de connexion DB** : Vérifier `config.php` et les paramètres MySQL
- **Page blanche** : Vérifier les logs PHP et les permissions
- **Erreur CSRF** : Vider le cache du navigateur

### Mises à Jour
- Sauvegarder la base avant mise à jour
- Tester en environnement de développement
- Mettre à jour progressivement

## Licence

Ce projet est sous licence MIT. Voir le fichier LICENSE pour plus de détails.

---

**Bibliothèque Locale - Plateforme de Gestion**

Développé avec ❤️ pour les bibliothèques modernes
