# Projet Helpdesk – TP Jour 4

## 1. Nom et objectif du projet

**Helpdesk** est une application PHP orientée objet de gestion de tickets pour un service informatique.

Le jour 4 relie l'application à une base **MySQL** avec PDO, et ajoute l'**authentification** et la **sécurisation** des formulaires et des accès.

## 2. Prérequis techniques

- PHP 8.4 avec l'extension `pdo_mysql` activée
- MySQL 8 (ou MariaDB), par exemple via WAMP
- Git

Vérifications :

```
php -v
php -m
```

`pdo_mysql` doit apparaître dans la liste de `php -m`.

## 3. Structure des dossiers

```
Helpdesk/
├── config/
│   ├── session.php                 Session et cookies sécurisés
│   ├── auth.php                    Protection des pages privées
│   └── security.php                Échappement, CSRF, méthodes HTTP, erreurs
├── database/
│   ├── schema.sql                  Création de la base et des tables
│   └── seed.sql                    Jeu de données de test
├── docs/                           Modélisation, bilans, base de données, sécurité
├── public/                         Pages accessibles depuis le navigateur
│   ├── login.php
│   ├── logout.php
│   ├── tickets.php
│   ├── ticket.php
│   ├── create-ticket.php
│   └── index.php
├── scripts/
│   └── create-user.php             Création d'un compte (mot de passe haché)
├── src/
│   ├── Controllers/                TicketController, AuthController
│   ├── Database/                   Database (connexion PDO unique)
│   ├── Entities/                   Ticket, User, Client, Technician, Comment
│   ├── Exceptions/                 AccessDeniedException
│   ├── Repositories/               TicketRepository, UserRepository
│   └── Services/                   TicketService, AuthService
├── templates/
│   └── nav.php                     Barre de navigation
├── tests/
├── .env.example                    Modèle de configuration
├── autoload.php
└── README.md
```

| Couche | Rôle |
|---|---|
| Controllers | Reçoivent la demande et appellent le service |
| Services | Appliquent les règles métier et les droits |
| Repositories | Exécutent les requêtes SQL avec PDO |
| Entities | Représentent les objets métier |

## 4. Installation

1. Récupérer le projet :

```
git clone <url-du-depot>
cd Helpdesk
```

2. Créer la base : exécuter `database/schema.sql` dans MySQL Workbench (ou `mysql -u root -p < database/schema.sql`).

3. Créer l'utilisateur MySQL de l'application :

```sql
CREATE USER 'helpdesk_user'@'localhost' IDENTIFIED BY 'mot_de_passe';
GRANT ALL PRIVILEGES ON helpdesk.* TO 'helpdesk_user'@'localhost';
```

4. Copier `.env.example` en `.env` et renseigner les identifiants :

```
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=helpdesk
DB_USER=helpdesk_user
DB_PASSWORD=mot_de_passe
```

Le fichier `.env` est exclu de Git et ne doit jamais être publié.

5. Créer un compte :

```
php scripts/create-user.php Prenom Nom email@exemple.fr MotDePasse123
```

Pour donner le rôle technicien :

```sql
UPDATE users SET role = 'technician' WHERE email = 'email@exemple.fr';
```

## 5. Commande de lancement

```
php -S localhost:8000 -t public
```

Puis ouvrir **http://localhost:8000/login.php**.

Lancer les tests (le serveur doit tourner dans un autre terminal) :

```
php tests/test-database.php
php -d zend.assertions=1 tests/test-ticket-repository.php
php -d zend.assertions=1 tests/test-ticket-service-mysql.php
php tests/test-auth.php
php tests/test-security.php
```

## 6. Fonctionnalités disponibles

- Connexion et déconnexion par e-mail et mot de passe
- Création d'un ticket par l'utilisateur connecté (statut initial `open`)
- Liste des tickets : ses propres tickets pour un utilisateur, tous pour un technicien ou un admin
- Consultation du détail d'un ticket
- Modification du statut (technicien et admin uniquement)
- Messages d'erreur clairs (titre vide, description trop courte, priorité invalide…)

## 7. Sécurité

- Requêtes SQL préparées
- Validation des données côté serveur
- Échappement des données affichées (`htmlspecialchars`)
- Jeton CSRF sur tous les formulaires
- Contrôle des droits sur chaque ticket
- Méthodes HTTP limitées (modifications et déconnexion en POST)
- Mots de passe hachés (`password_hash` / `password_verify`)
- Session régénérée à la connexion et détruite à la déconnexion

Le détail des protections et des tests est dans `docs/securite.md`.
