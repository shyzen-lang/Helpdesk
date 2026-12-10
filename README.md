# Projet Helpdesk – TP Jour 3

## 1. Nom et objectif du projet

**Helpdesk** est une application PHP orientée objet de gestion de tickets pour un service informatique.
Un utilisateur peut signaler un problème (ticket), le consulter et le faire fermer.

Le jour 3 organise le projet en **couches** : entités, repository, service et contrôleur.

## 2. Prérequis techniques

- PHP 8.4
- Git
- Aucune base de données

Vérifier l'installation de PHP :

```
php -v
```

## 3. Structure des dossiers

```
Helpdesk/
├── docs/
│   ├── bilan-j1.md
│   ├── bilan-j2.md
│   └── modelisation.md
├── examples/                       Scripts de démonstration
│   ├── demo_notifications.php
│   ├── demo_relations.php
│   ├── demo_repository.php
│   └── test_relations.php
├── public/
│   └── index.php                   Point d'entrée de l'application
├── src/
│   ├── Contract/
│   │   └── NotifiableInterface.php
│   ├── Controllers/                Coordination des demandes
│   │   └── TicketController.php
│   ├── Entities/                   Objets métier
│   │   ├── Client.php
│   │   ├── Comment.php
│   │   ├── Technician.php
│   │   ├── Ticket.php
│   │   └── User.php
│   ├── Exceptions/                 Exceptions spécifiques
│   ├── Repositories/               Accès aux données
│   │   ├── InMemoryTicketRepository.php
│   │   └── TicketRepositoryInterface.php
│   └── Services/                   Règles métier
│       └── TicketService.php
├── tests/
│   ├── test-application.php
│   ├── test-encapsulations.php
│   ├── test-heritage.php
│   ├── test-interfaces.php
│   ├── test-opérations.php
│   ├── test-ticket-controller.php
│   ├── test-ticket-service.php
│   └── test-ticket.php
├── autoload.php                    Chargement automatique des classes
├── index.php                       Scénario du jour 1
└── README.md
```

| Couche | Rôle |
|---|---|
| Entities | Représenter les objets métier (ticket, utilisateur…) |
| Repositories | Enregistrer, retrouver et supprimer les tickets |
| Services | Appliquer les règles métier |
| Controllers | Recevoir les demandes et appeler le service |

## 4. Installation

```
git clone <url-du-depot>
cd Helpdesk
```

Aucune dépendance à installer : les classes sont chargées par `autoload.php` (namespace `App\` → dossier `src/`, convention PSR-4).

## 5. Commande de lancement

```
php public/index.php
```

Lancer les tests :

```
php -d zend.assertions=1 tests/test-ticket-service.php
php -d zend.assertions=1 tests/test-ticket-controller.php
php -d zend.assertions=1 tests/test-application.php
```

## 6. Fonctionnalités disponibles

- Créer un ticket (titre et description obligatoires, statut initial `ouvert`)
- Afficher la liste des tickets
- Consulter le détail d'un ticket
- Fermer un ticket (refusé s'il est déjà fermé)
- Supprimer un ticket
- Signaler les erreurs métier avec un message clair (ticket introuvable, titre vide…)

Les tickets sont stockés **en mémoire** : ils disparaissent à la fin du script.
