# Revue de sécurité – Jour 5

## Checklist

| # | Contrôle | État | Preuve |
|---|---|---|---|
| 1 | Requêtes PDO préparées pour toutes les données saisies | ✅ Conforme | `src/Repositories/` : toutes les valeurs passent par des paramètres (`:id`, `:email`, `:title`…). Seul `findAll()` utilise `query()`, sans aucune donnée variable |
| 2 | Données affichées échappées avec `htmlspecialchars` | ✅ Conforme | Fonction `e()` dans `config/security.php` (`ENT_QUOTES`, `UTF-8`), utilisée pour chaque valeur affichée dans `public/` et `templates/` |
| 3 | Champs obligatoires contrôlés côté serveur | ✅ Conforme | `TicketService::createTicket()` et l'entité `Ticket` : titre non vide (≤ 180 caractères), description de 10 à 5 000 caractères. Les attributs HTML `required` / `minlength` ne sont qu'un confort |
| 4 | Statut et priorité limités à une liste autorisée | ✅ Conforme | Constantes `PRIORITIES` et `STATUSES` du service (`in_array(..., true)`), entité `Ticket`, et `ENUM` dans `database/schema.sql` |
| 5 | Erreurs techniques non affichées | ✅ Conforme | `Database` renvoie « Connexion a la base impossible. » ; `config/security.php` masque les erreurs (`display_errors = 0`) et envoie les exceptions au journal avec `error_log()` |
| 6 | Identifiants MySQL absents du dépôt | ✅ Conforme | Identifiants dans `.env`, exclu par `.gitignore` ; seul `.env.example` (sans secret) est versionné |
| 7 | Mots de passe hachés et pages réservées protégées | ✅ Conforme | `password_hash()` / `password_verify()` dans `AuthService` ; `config/auth.php` redirige vers la connexion ; session régénérée à la connexion et détruite à la déconnexion |
| 8 | Modifications en POST avec protection CSRF | ✅ Conforme | `allow_methods()` (405 sinon) ; jeton `csrf_field()` / `csrf_check()` avec `hash_equals()` sur la connexion, la déconnexion, la création et le changement de statut (403 sinon) |

**Vérification du point 6**

```
git ls-files | findstr .env
```

Résultat attendu : seulement `.env.example`.

## Corrections effectuées pendant la revue

| Anomalie | Correction | Couche |
|---|---|---|
| ANO-01 : `public/index.php` créait et fermait des tickets à chaque visite (GET), sans contrôle de droits | Démo déplacée dans `examples/demo-mysql.php` ; `index.php` redirige vers la liste | View / Controller |
| ANO-02 : longueur de la description comptée en octets (`éééééé` accepté) | Comptage en caractères UTF-8 (`preg_match_all('/./us', ...)`) | Service |

## Tests réalisés

| Test | Résultat attendu | Résultat |
|---|---|---|
| Apostrophes dans un champ texte (`L'imprimante n'imprime plus`) | Enregistré et affiché correctement | PASS |
| Injection SQL (`' OR 1=1 -- ; DROP TABLE tickets;`) | Stockée comme du texte, table intacte | PASS |
| Balises HTML dans le titre (`<script>alert(1)</script>`) | Affichées comme du texte (`&lt;script&gt;`) | PASS |
| Priorité non prévue (`urgentissime`) | Refusée : « Priorite invalide. » | PASS |
| Statut non prévu | Refusé : « Statut invalide. » | PASS |
| Formulaire sans jeton / avec faux jeton CSRF | Refusé (403) | PASS |
| Ticket d'un autre utilisateur | Refusé (403) | PASS |
| Erreur de connexion à la base (mauvais mot de passe) | Message neutre, sans identifiant ni `SQLSTATE` | PASS |

Tests automatisés : `php tests/test-security.php`, `php tests/test-auth.php` et `php tests/test-database.php` (serveur lancé avec `php -S localhost:8000 -t public`).

## Limites connues

- **Pas de limitation des tentatives de connexion** : un mot de passe peut être testé sans limite (pas de blocage temporaire).
- **HTTPS non utilisé en local** : le cookie de session n'a l'attribut `Secure` qu'en HTTPS ; à activer en production.
- **Pas d'expiration de session par inactivité**.
- **Politique de mot de passe minimale** : 8 caractères, sans exigence de complexité.
- **Rôle admin** : mêmes droits que le technicien, aucune fonction d'administration spécifique (gestion des utilisateurs) n'est développée.
- **Pas d'en-têtes de sécurité HTTP** (Content-Security-Policy, X-Frame-Options).
- **Journal des erreurs** : écrit dans le journal par défaut de PHP, sans format dédié.
