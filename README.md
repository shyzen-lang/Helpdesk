# Helpdesk

## Présentation

**Helpdesk** est une application web de gestion de tickets pour un service informatique.
Les utilisateurs déposent des demandes d'assistance et suivent leur évolution ; les techniciens consultent l'ensemble des demandes et font évoluer leur statut.

Projet réalisé en PHP 8 orienté objet, avec une architecture en couches (Entities, Repositories, Services, Controllers).

## Fonctionnalités disponibles

| Fonctionnalité | État |
|---|---|
| Connexion / déconnexion (e-mail et mot de passe) | Fonctionnel |
| Protection des pages réservées aux utilisateurs connectés | Fonctionnel |
| Liste des tickets (ses tickets pour un utilisateur, tous pour un technicien ou un admin) | Fonctionnel |
| Création d'un ticket (titre, description, priorité) avec validation | Fonctionnel |
| Détail d'un ticket | Fonctionnel |
| Modification du statut (technicien et admin) | Fonctionnel |
| Assignation d'un ticket à un technicien | Non réalisé dans l'interface (existe seulement dans le modèle objet) |
| Commentaires sur un ticket | Non réalisé dans l'interface (existe seulement dans le modèle objet) |
| Recherche, filtres, pagination | Non réalisé |
| Inscription depuis l'interface | Non réalisé (comptes créés en ligne de commande) |

**Rôles**

| Rôle | Droits |
|---|---|
| `user` | Crée des tickets et consulte uniquement les siens |
| `technician` | Consulte tous les tickets et modifie leur statut |
| `admin` | Mêmes droits que le technicien |

## Technologies

- PHP 8.4 (programmation orientée objet, sans framework)
- MySQL 8 / MariaDB, accès avec PDO
- Bootstrap 5.3 (chargé depuis le CDN jsdelivr)
- Git et GitHub

## Prérequis

- PHP 8.4 ou plus, avec l'extension **pdo_mysql** activée
- Un serveur MySQL (par exemple via WAMP)
- Git
- Une connexion Internet pour charger Bootstrap

Vérifications :

```
php -v
php -m
```

`pdo_mysql` doit apparaître dans la liste. Sinon, dans `php.ini`, retirer le `;` devant `extension=pdo_mysql`.

## Installation

```
git clone <https://github.com/shyzen-lang/Helpdesk>
cd Helpdesk
```

Aucune dépendance à installer : les classes sont chargées par `autoload.php` (convention PSR-4, namespace `App\` → dossier `src/`).

## Configuration de la base de données

1. Créer la base et les tables :

```
mysql -u root -p < database/schema.sql
```

Le script est non destructif : il crée la base `helpdesk` et les tables `users` et `tickets` seulement si elles n'existent pas.

2. Charger les données de démonstration (facultatif, sur une base vide) :

```
mysql -u root -p < database/seed.sql
```

3. Créer l'utilisateur MySQL de l'application (dans un client MySQL connecté en `root`) :

```sql
CREATE USER 'helpdesk_user'@'localhost' IDENTIFIED BY 'choisir_un_mot_de_passe';
GRANT ALL PRIVILEGES ON helpdesk.* TO 'helpdesk_user'@'localhost';
```

4. Copier le fichier d'exemple et renseigner les identifiants :

```
copy .env.example .env
```

```
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=helpdesk
DB_USER=helpdesk_user
DB_PASSWORD=choisir_un_mot_de_passe
```

Le fichier `.env` est exclu de Git par `.gitignore` : il ne doit jamais être publié.

5. Vérifier la connexion :

```
php tests/test-database.php
```

La ligne « Test 1 - Paramètres corrects : OK » doit s'afficher. En cas d'erreur de configuration, l'application affiche seulement « Connexion a la base impossible. », sans aucun identifiant.

## Lancement

```
php -S localhost:8000 -t public
```

Puis ouvrir **http://localhost:8000**.

Le serveur intégré de PHP est réservé au développement et à la démonstration, pas à la production.

## Comptes de démonstration (fictifs uniquement)

Créés par `database/seed.sql`. Mot de passe commun : `MotDePasseTest123!`

| E-mail | Rôle |
|---|---|
| alice@helpdesk.test | user |
| bob@helpdesk.test | user |
| tech@helpdesk.test | technician |
| admin@helpdesk.test | admin |

Pour créer un autre compte (mot de passe haché automatiquement) :

```
php scripts/create-user.php Prenom Nom email@exemple.test MotDePasse123
```

## Tests et recette

Le serveur doit tourner dans un autre terminal pour les tests HTTP.

```
php tests/test-database.php
php -d zend.assertions=1 tests/test-ticket-service-mysql.php
php tests/test-auth.php
php tests/test-security.php
```

Documents :

- `docs/recette-j5.md` : recette fonctionnelle (scénarios REC-01 à REC-08)
- `docs/revue-securite-j5.md` : revue de sécurité
- `docs/captures/` : captures des pages principales

## Limites connues

- Pas de limitation du nombre de tentatives de connexion.
- Pas d'expiration de session par inactivité ; cookie `Secure` actif uniquement en HTTPS.
- Le rôle `admin` n'a aucune fonction spécifique (pas de gestion des utilisateurs).
- L'assignation à un technicien et les commentaires ne sont pas disponibles dans l'interface.
- Pas de recherche, de filtres ni de pagination dans la liste des tickets.
- Bootstrap est chargé depuis un CDN : sans connexion Internet, les pages restent utilisables mais sans mise en forme.
- Les anciens scripts de test des jours 1 à 3 (`tests/test-ticket.php`, `test-operations.php`…) portent sur les premières versions des classes et ne font pas partie de la recette finale.

## Auteur et contexte pédagogique

Projet réalisé par **Brunet Thibault** dans le cadre du module **Développement PHP 8 orienté objet** – IPSSI.
Projet pédagogique : les données et comptes fournis sont fictifs.
