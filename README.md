# LACasbl — Application web de gestion et de traçabilité des distributions humanitaires

Application PHP développée sur la base de la modélisation présentée dans le projet tutoré
*« Conception et implémentation d'une application web de gestion et de traçabilité des
distributions humanitaires : cas de l'ONG LACasbl »* (territoire de Nyunzu, Tanganyika, RDC).

## 1. Entités du système (issues du MCD, section 2.5)

| Entité | Description |
|---|---|
| **Bénéficiaire** | Personne inscrite dans un programme de LACasbl, identifiée par un identifiant unique |
| **Organisation paysanne (OP)** | Groupement paysan auquel appartient un bénéficiaire |
| **Centre** | Centre communautaire d'alphabétisation ou Centre d'Intérêt Commun (CIC), géolocalisé |
| **Kit / intrant** | Article distribué (kit alphabétisation, kit AGR, kit encadreur...) |
| **Distribution** | Attribution d'un ou plusieurs kits à un bénéficiaire, dans un centre, par un agent |
| **Utilisateur / Agent** | Personnel de LACasbl (administrateur, superviseur, agent de terrain, gestionnaire) |

## 2. Prérequis techniques

- PHP 8.0 ou supérieur (extension **PDO MySQL** activée)
- Serveur MySQL / MariaDB
- Serveur web (Apache, Nginx) ou le serveur intégré de PHP
- Connexion internet (pour Bootstrap, Bootstrap Icons et Leaflet, chargés via CDN)

## 3. Installation

1. Copiez le dossier `lacasbl_app` dans le répertoire de votre serveur web
   (ex. `htdocs/`, `www/` ou `var/www/html/`).
2. Créez la base de données en important le fichier `database/schema.sql` :
   ```
   mysql -u root -p < database/schema.sql
   ```
   Ce script crée la base `lacasbl_db`, toutes les tables, ainsi que des données de
   démonstration (centres, kits, organisations, et un compte administrateur).
3. Ouvrez `config/database.php` et adaptez les identifiants de connexion
   (`HOST`, `DBNAME`, `USER`, `PASS`) à votre environnement.
4. Si nécessaire, ajustez `BASE_URL` dans `config/config.php` selon le chemin de
   déploiement (ex. `/lacasbl_app/` si l'application n'est pas à la racine du site).
5. Lancez le serveur (exemple avec le serveur intégré de PHP, pour un test local) :
   ```
   php -S localhost:8000
   ```
6. Ouvrez `http://localhost:8000/index.php` dans votre navigateur.

## 4. Connexion de démonstration

- **Email :** admin@lacasbl.org
- **Mot de passe :** Admin@2026

*(Pensez à changer ce mot de passe dès la première connexion, ou à créer un nouvel
administrateur puis à supprimer/désactiver ce compte.)*

## 5. Logo de l'organisation

La page d'accueil (`index.php`) comporte un emplacement dédié (cercle blanc central)
destiné au logo de LACasbl, ainsi qu'un emplacement pour le logo du partenaire PAM/WFP.
Voir `assets/img/LISEZ-MOI.txt` pour les instructions de remplacement des logos
temporaires.

## 6. Structure du projet

```
lacasbl_app/
├── config/                 Configuration (BD, constantes de l'application)
├── includes/                Éléments communs (en-tête, pied de page, auth, fonctions)
├── assets/                  CSS, JS, images (dont le logo)
├── database/                Script SQL de création de la base de données
├── beneficiaires/           CRUD des bénéficiaires + fiche de traçabilité
├── organisations/           CRUD des organisations paysannes
├── centres/                 CRUD des centres + carte interactive (Leaflet/OSM)
├── kits/                    CRUD des kits / intrants
├── distributions/           CRUD des distributions (avec kits multiples)
├── utilisateurs/            Gestion des comptes utilisateurs (admin uniquement)
├── rapports/                Tableaux statistiques et export CSV
├── index.php                 Page d'accueil publique (avec emplacement du logo)
├── login.php / logout.php    Authentification
└── dashboard.php             Tableau de bord après connexion
```

## 7. Rôles et permissions

| Rôle | Droits principaux |
|---|---|
| **Administrateur** | Accès complet : utilisateurs, centres, tous les modules |
| **Superviseur** | Gestion des bénéficiaires, distributions, organisations, kits ; rapports |
| **Agent de terrain** | Enregistrement des bénéficiaires et des distributions |
| **Gestionnaire / bailleur** | Consultation des rapports et tableaux de bord |

## 8. Sécurité

- Mots de passe hachés avec `password_hash()` (bcrypt)
- Requêtes SQL préparées (PDO) contre les injections SQL
- Échappement systématique des sorties HTML (protection XSS)
- Contrôle d'accès par rôle sur chaque page sensible

## 9. Pistes d'évolution

- Authentification à deux facteurs pour les administrateurs
- Mode hors-ligne avec synchronisation différée (zones à connectivité limitée)
- Alerte automatique en cas de doublon de bénéficiaire
- Génération de rapports PDF en plus de l'export CSV
