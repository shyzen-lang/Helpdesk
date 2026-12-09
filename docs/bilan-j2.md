# Bilan – Jour 2

## 1. Pourquoi un ticket ne doit-il pas hériter de User ?

Un ticket n'**est** pas un utilisateur, il est **créé par** un utilisateur. On utilise donc une relation, pas l'héritage.

## 2. Quel est l'intérêt de rendre User abstraite ?

Empêcher de créer un utilisateur générique et obliger chaque enfant à définir `getRole()`.

## 3. Quelle différence existe-t-il entre une classe abstraite et une interface ?

Une classe abstraite peut contenir du code et des propriétés (un seul `extends`). Une interface ne contient que des signatures de méthodes (plusieurs `implements` possibles).

## 4. Pourquoi utiliser une interface pour les notifications ?

`Ticket` et `Comment` n'ont pas de parent commun mais doivent respecter le même contrat.

## 5. Quel est l'intérêt du polymorphisme dans une application qui doit évoluer ?

On peut ajouter de nouveaux types d'objets sans modifier le code existant.

## 6. Pourquoi est-il préférable qu'un service dépende d'une interface plutôt que d'une classe concrète ?

Le service accepte toute classe qui respecte le contrat, ce qui le rend plus souple.

## 7. Dans quel cas une relation entre objets est-elle préférable à l'héritage ?

Quand un objet **a** un autre objet (un ticket a un créateur) au lieu d'**en être** un.