# Base de données Helpdesk


## Relation

`tickets.user_id` → `users.id` : un utilisateur peut avoir plusieurs tickets, un ticket appartient à un seul utilisateur.
`ON DELETE RESTRICT` empêche de supprimer un utilisateur qui a encore des tickets.

## Contraintes

- `PRIMARY KEY` : `id` identifie chaque ligne de façon unique.
- `UNIQUE` : deux utilisateurs ne peuvent pas avoir le même e-mail.
- `FOREIGN KEY` : un ticket doit appartenir à un utilisateur existant.
- `ENUM` : priorité, statut et rôle n'acceptent que les valeurs prévues.
- `password` : stocke un hash, jamais le mot de passe en clair.