# Fiche de recette – Jour 5

## Environnement

| Élément | Valeur |
|---|---|
| Date | 14/12/2026 |
| Testeur | Brunet Thibault |
| PHP | 8.6 (`php -v`) |
| Base | MySQL – base `helpdesk` |
| URL | http://localhost:8000 (`php -S localhost:8000 -t public`) |

**Comptes de test (fictifs)**

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Utilisateur | test@helpdesk.fr | MotDePasseTest123! |
| Utilisateur 2 | bob@helpdesk.fr | MotDePasseTest123! |
| Technicien | tech@helpdesk.fr | MotDePasseTest123! |

Création :

```
php scripts/create-user.php Test Utilisateur test@helpdesk.fr MotDePasseTest123!
php scripts/create-user.php Bob Test bob@helpdesk.fr MotDePasseTest123!
php scripts/create-user.php Tom Tech tech@helpdesk.fr MotDePasseTest123!
```

```sql
UPDATE users SET role = 'technician' WHERE email = 'tech@helpdesk.fr';
```

Vérification préalable de la base : `php tests/test-database.php` → « Paramètres corrects : OK ».

## Statuts

- **PASS** : résultat observé conforme au résultat attendu
- **FAIL** : résultat différent du résultat attendu
- **BLOCKED** : test impossible à exécuter (dépendance en échec)
- **N/A** : fonctionnalité hors périmètre

## Scénarios

| ID | Scénario | Étapes | Résultat attendu | Résultat observé | Statut | Preuve |
|---|---|---|---|---|---|---|
| REC-01 | Ouverture de l'application | Ouvrir `http://localhost:8000/login.php` | La page de connexion s'affiche sans erreur | La page s'ouvre bien | Pass | Capture |
| REC-02 | Affichage de la liste | Se connecter en technicien, ouvrir `/tickets.php` | Les tickets existants sont affichés | Liste des tickets affichée | Pass | Capture |
| REC-03 | Création valide | Connecté en utilisateur : `/create-ticket.php`, titre « Imprimante hors service », description « Bourrage papier permanent. », priorité Haute | Message « Ticket #… créé » ; ticket présent en base | Ticket crée | Pass | #26 |
| REC-04 | Création invalide | Même formulaire avec description « Panne » (trop courte) | Message d'erreur ; aucun ticket créé (nombre de tickets inchangé) | Description trop courte | Pass | Capture |
| REC-05 | Détail d'un ticket | Depuis `/tickets.php`, cliquer sur le ticket de REC-03 | Titre, description, priorité et statut du ticket affichés | détails du ticket #26 affichés | Pass | Capture |
| REC-06 | Identifiant inexistant | Ouvrir `/ticket.php?id=999999` | Message « Le ticket #999999 est introuvable. » (404), sans erreur technique | « id=999999 : message "Le ticket #999999 est introuvable." (404) ; id=abc : "Identifiant de ticket invalide." (400) ; aucune erreur technique affichée » ; | Pass | Capture / note |
| REC-07 | Changement de statut | En technicien, sur le ticket de REC-03 : statut « En cours » → Modifier | Message « Statut mis à jour. » ; statut `in_progress` en base | Technicien : statut passé à in_progress | Pass | Capture |
| REC-08 | Accès non autorisé | 1) Déconnecté : ouvrir `/tickets.php`. 2) Connecté en Bob : ouvrir le ticket de REC-03 | 1) Redirection vers la connexion. 2) « Vous n'avez pas acces a ce ticket. » (403) | « Déconnecté : /tickets.php et /create-ticket.php redirigent vers /login.php ; connecté en Bob : ticket #X absent de la liste et accès direct refusé ("Vous n'avez pas acces a ce ticket.") » | Pass | Capture / note |

**Vérifications en base** (MySQL Workbench)

| Après | Requête | Attendu |
|---|---|---|
| REC-03 | `SELECT * FROM tickets ORDER BY id DESC LIMIT 1;` | Le ticket créé, statut `open`, `user_id` de l'utilisateur connecté |
| REC-04 | `SELECT COUNT(*) FROM tickets;` | Même nombre qu'avant la tentative |
| REC-07 | `SELECT status FROM tickets WHERE id = <id REC-03>;` | `in_progress` |

## Anomalies

| ID | Scénario | Description | Étapes pour reproduire | Gravité | Priorité |
|---|---|---|---|---|---|
| _ANO-01_ | | | | | |

Gravité : **Bloquante** (empêche une fonction principale), **Majeure**, **Mineure**.

## Synthèse

| Statut | Nombre |
|---|---|
| PASS | 8 |
| FAIL | 0 |
| BLOCKED | 0 |
| N/A | 0 |

