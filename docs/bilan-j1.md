# Bilan Jour 1

## 1. Quelle est la différence entre une classe et un objet ?

Une classe est un modèle : elle décrit les propriétés et les méthodes qu'auront les objets.
Un objet est un élément concret créé à partir de ce modèle.

## 2. Pourquoi peut-on créer plusieurs objets à partir d'une même classe ?

Parce que la classe n'est qu'un modèle. Chaque objet créé avec new a ses propres valeurs.

## 3. Quel est le rôle du constructeur ?

Le constructeur est appelé automatiquement au moment du new. Il sert à donner les valeurs de départ aux propriétés de l'objet.

## 4. À quoi servent les propriétés ?

Les propriétés servent à stocker les informations d'un objet.

## 5. Quelle est la différence entre une propriété et une méthode ?

Une propriété est une donnée : ce que l'objet possède (le titre).
Une méthode est une action : ce que l'objet fait changeTitle(), close().

## 6. Pourquoi utilise-t-on des propriétés privées ?

Pour empêcher qu'on les modifie directement depuis l'extérieur de la classe. Ainsi, toute modification passe par une méthode publique à l'intérieur de la classe qui peut vérifier la valeur.

## 7. Quel est le rôle d'une méthode publique ?

Une méthode publique peut être appelée depuis l'extérieur de la classe. Elle permet de lire ou de modifier l'objet de façon contrôlée.

## 8. Pourquoi faut-il contrôler les valeurs reçues par une méthode ?

Pour éviter d'enregistrer des données incorrectes et garder un objet cohérent.

## 9. Quelle différence existe entre une méthode d'instance et une méthode statique ?

Une méthode d'instance s'utilise sur un objet et agit sur ses propres données.
Une méthode statique appartient à la classe et s'utilise sans créer d'objet.

## 10. Pourquoi est-il préférable de séparer la classe Ticket du fichier qui exécute le scénario ?

Le code est mieux organisé et plus facile à lire.
La classe peut être réutilisée dans plusieurs fichiers
Si on modifie la classe, on ne le fait qu'à un seul endroit.
