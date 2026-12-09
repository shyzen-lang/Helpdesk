# Projet Helpdesk – TP Jour 1

Application PHP de gestion de tickets pour un service informatique.
Un ticket représente une demande d'un collaborateur (panne, accès, etc.).

## Prérequis

- PHP 8.4
- Vérifier l'installation : `php -v`

## Structure du projet

```
Helpdesk/
├── docs/
│   ├── modelisation.md        Modélisation des objets
│   └── bilan-j1.md            Réponses aux questions du jour 1
├── src/
│   └── Ticket.php             Classe Ticket
├── tests/
│   ├── test-ticket.php
│   ├── test-operations.php
│   └── test-encapsulation.php
├── index.php                  Scénario de démonstration
└── README.md
```

## Lancer le projet

Depuis le dossier `Helpdesk` :

```
php index.php
```

Le scénario crée trois tickets, les affiche, modifie une priorité et un titre,
ferme un ticket, puis affiche l'état final.

## Lancer les tests

```
php tests/test-ticket.php
php tests/test-operations.php
php tests/test-encapsulation.php
```

## Classe Ticket

**Propriétés (privées) :** id, title, description, priority, status

**Méthodes :**

| Méthode | Rôle |
|---|---|
| `getId()`, `getTitle()`, `getPriority()`, `getStatus()` | Lire les informations |
| `display()` | Afficher le ticket |
| `changeTitle()` | Modifier le titre |
| `changePriority()` | Modifier la priorité |
| `close()` | Fermer le ticket |

## Règles métier

- Priorités autorisées : `basse`, `normale`, `haute`, `critique`
- États autorisés : `ouvert`, `en_cours`, `ferme`
- Le titre ne peut pas être vide ou composé uniquement d'espaces
- Une valeur invalide déclenche une `InvalidArgumentException`
