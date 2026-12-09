# Projet Helpdesk – TP Jour 2

Application PHP de gestion de tickets pour un service informatique.
Le jour 2 fait évoluer le modèle avec des relations entre objets, l'héritage et les interfaces.

## Prérequis

- PHP 8.4
- Vérifier l'installation : `php -v`

## Structure du projet

```
Helpdesk/
├── examples/
│   ├── demo_notifications.php
│   ├── demo_relations.php
│   └── test_relations.php
├── src/
│   ├── Contract/
│   │   └── NotifiableInterface.php   Contrat des objets notifiables
│   ├── Client.php                    Hérite de User
│   ├── Comment.php
│   ├── Technician.php                Hérite de User
│   ├── Ticket.php
│   └── User.php                      Classe abstraite
├── tests/
│   ├── test-encapsulations.php
│   ├── test-heritage.php
│   ├── test-interfaces.php
│   ├── test-opérations.php
│   └── test-ticket.php
├── index.php                         Scénario de démonstration
└── README.md
```

## Lancer les démonstrations

Depuis le dossier `Helpdesk` :

```
php index.php
php examples/demo_relations.php
php examples/demo_notifications.php
```

## Lancer les tests du jour 2

```
php -d zend.assertions=1 examples/test_relations.php
php -d zend.assertions=1 tests/test-heritage.php
php -d zend.assertions=1 tests/test-interfaces.php
```

L'option `-d zend.assertions=1` active les `assert()`.

Les autres fichiers de `tests/` (`test-ticket.php`, `test-opérations.php`, `test-encapsulations.php`)
viennent du jour 1.

## Activité 1 – Relations entre objets

- Un ticket connaît son **créateur** (`User`).
- Un ticket peut être **affecté à un technicien** : `assignTo()`, `getAssignedTechnician()`, `unassign()`.
- Un ticket contient **plusieurs commentaires** : `addComment()`, `getComments()`.

## Activité 2 – Héritage

- `User` est une **classe abstraite** : on ne peut pas l'instancier directement.
- Méthodes communes : `getId()`, `getName()`, `getEmail()`, `getDisplayName()`.
- `Client` et `Technician` héritent de `User` avec `extends`.
- `getRole()` est redéfinie dans chaque classe enfant :
  - `Client` → `Client`
  - `Technician` → `Technicien`
- `Technician` possède une **spécialité** : Réseau, Système, Support utilisateur, Matériel informatique.

## Activité 3 – Interfaces et polymorphisme

- `NotifiableInterface` impose la méthode `getNotificationMessage(): string`.
- `Ticket` et `Comment` implémentent cette interface.
- La fonction `displayNotification(NotifiableInterface $item)` accepte n'importe quel objet notifiable,
  sans connaître sa classe exacte.

## Règles métier

- Priorités autorisées : `basse`, `normale`, `haute`, `critique`
- États autorisés : `ouvert`, `en_cours`, `ferme`
- Le titre d'un ticket et le contenu d'un commentaire ne peuvent pas être vides
- L'adresse e-mail d'un utilisateur doit être valide
- Une valeur invalide déclenche une `InvalidArgumentException`
