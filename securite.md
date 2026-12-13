# Sécurité – Helpdesk

## Protections appliquées

| Protection | Mise en œuvre | Fichiers |
|---|---|---|
| Requêtes SQL préparées | Toutes les valeurs passent par des paramètres (`:id`, `:email`…), jamais par concaténation | `src/Repositories/` |
| Validation côté serveur | Titre (1 à 180 caractères), description (10 à 5 000), priorité et statut limités aux valeurs autorisées, types vérifiés | `TicketService`, `TicketController` |
| Échappement à l'affichage | `e()` = `htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8')` sur toute donnée affichée | `config/security.php` |
| Protection CSRF | Jeton aléatoire en session (`random_bytes`), champ caché dans chaque formulaire, vérifié avec `hash_equals()` → 403 sinon | `config/security.php` |
| Contrôle des droits | Un utilisateur ne voit que ses tickets ; technicien et admin voient tout et sont seuls à changer un statut → 403 sinon | `TicketService`, `AccessDeniedException` |
| Méthodes HTTP | Chaque page n'accepte que les méthodes prévues ; modifications et déconnexion en POST → 405 sinon | `allow_methods()` |
| Pages privées | Redirection vers la connexion sans session | `config/auth.php` |
| Session | Cookie `HttpOnly`, `SameSite=Lax`, `Secure` en HTTPS ; identifiant régénéré à la connexion ; session et cookie détruits à la déconnexion | `config/session.php`, `AuthService` |
| Mots de passe | Stockés avec `password_hash()`, vérifiés avec `password_verify()` | `AuthService` |
| Erreurs techniques | Masquées à l'utilisateur et écrites dans le journal | `config/security.php` |

## Fichiers de contrôle d'accès

- `config/session.php` : démarrage sécurisé de la session
- `config/auth.php` : protection des pages privées
- `config/security.php` : échappement, CSRF, méthodes HTTP, erreurs
- `src/Exceptions/AccessDeniedException.php` : accès refusé à un ticket

## Tests de sécurité réalisés

Script : `tests/test-security.php` (serveur lancé avec `php -S localhost:8000 -t public`).

| Test | Résultat attendu | Résultat |
|---|---|---|
| Apostrophe dans un titre | Enregistrée correctement | OK |
| Injection SQL dans un champ (`' OR 1=1 --`, `DROP TABLE`) | Stockée comme du texte, table intacte | OK |
| Formulaire sans jeton CSRF | Refusé (403) | OK |
| Formulaire avec un jeton CSRF incorrect | Refusé (403) | OK |
| Titre contenant des balises HTML | Affiché comme du texte (`&lt;script&gt;`) | OK |
| Accès au ticket d'un autre utilisateur | Refusé (403) et absent de sa liste | OK |
| Modification sans être connecté | Redirection vers la connexion | OK |
| Modification de statut par un simple utilisateur | Refusée (403) | OK |
| Méthode HTTP non prévue (PUT, déconnexion en GET) | Refusée (405) | OK |
| Titre vide, priorité inconnue | Refusés avec un message clair | OK |