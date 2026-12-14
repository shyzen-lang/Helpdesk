<?php

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/http.php';

use App\Database\Database;
use App\Repositories\UserRepository;
use App\Services\AuthService;

$pdo = Database::getConnection();
$auth = new AuthService(new UserRepository());
$suffix = time();
$password = 'MotDePasseTest123!';

$alice = "alice.$suffix@helpdesk.fr";
$bob = "bob.$suffix@helpdesk.fr";
$tech = "tech.$suffix@helpdesk.fr";

$ids = [
    $auth->register('Alice', 'Test', $alice, $password),
    $auth->register('Bob', 'Test', $bob, $password),
    $auth->register('Tom', 'Tech', $tech, $password),
];
$pdo->prepare("UPDATE users SET role = 'technician' WHERE id = :id")->execute(['id' => $ids[2]]);

$aliceCookie = login_as($alice, $password);
$form = request('GET', '/create-ticket.php', [], $aliceCookie);
$token = csrf_from($form['body']);

echo "--- Formulaires ---" . PHP_EOL;

$response = request('POST', '/create-ticket.php', [
    'title' => 'Sans jeton', 'description' => 'Requete sans jeton CSRF.', 'priority' => 'normale'
], $aliceCookie);
check($response['status'] === 403, 'CSRF : formulaire sans jeton refusé (403)');

$response = request('POST', '/create-ticket.php', [
    'csrf_token' => 'faux', 'title' => 'Faux jeton', 'description' => 'Requete avec un faux jeton.', 'priority' => 'normale'
], $aliceCookie);
check($response['status'] === 403, 'CSRF : faux jeton refusé (403)');

$response = request('PUT', '/create-ticket.php', [], $aliceCookie);
check($response['status'] === 405, 'Méthode HTTP non autorisée refusée (405)');

$response = request('POST', '/create-ticket.php', [
    'csrf_token' => $token, 'title' => '', 'description' => 'Description valide.', 'priority' => 'normale'
], $aliceCookie);
check(str_contains($response['body'], 'Le titre est obligatoire'), 'Validation serveur : titre vide refusé');

$response = request('POST', '/create-ticket.php', [
    'csrf_token' => $token, 'title' => 'Test', 'description' => 'Description valide.', 'priority' => 'urgentissime'
], $aliceCookie);
check(str_contains($response['body'], 'Priorite invalide'), 'Validation serveur : priorité inconnue refusée');

$response = request('POST', '/create-ticket.php', [
    'csrf_token' => $token,
    'title' => "L'imprimante n'imprime plus",
    'description' => "Test d'injection : ' OR 1=1 -- ; DROP TABLE tickets;",
    'priority' => 'haute'
], $aliceCookie);
preg_match('/id=(\d+)/', $response['location'], $m);
$sqlTicketId = (int) ($m[1] ?? 0);
$saved = $pdo->prepare('SELECT title, description FROM tickets WHERE id = :id');
$saved->execute(['id' => $sqlTicketId]);
$row = $saved->fetch();
$saved->closeCursor();
check(
    $row !== false && $row['title'] === "L'imprimante n'imprime plus",
    'Apostrophe dans le titre : enregistrée correctement'
);
check(
    $row !== false && str_contains($row['description'], 'DROP TABLE') && (int) $pdo->query('SELECT COUNT(*) FROM tickets')->fetchColumn() > 0,
    'Injection SQL : stockée comme du texte, la table existe toujours'
);

$response = request('POST', '/create-ticket.php', [
    'csrf_token' => $token,
    'title' => '<script>alert(1)</script>',
    'description' => 'Titre contenant des balises HTML.',
    'priority' => 'normale'
], $aliceCookie);
preg_match('/id=(\d+)/', $response['location'], $m);
$ticketId = (int) ($m[1] ?? 0);

$page = request('GET', '/ticket.php?id=' . $ticketId, [], $aliceCookie);
check(
    !str_contains($page['body'], '<script>alert(1)</script>') && str_contains($page['body'], '&lt;script&gt;'),
    'Balises HTML dans le titre : affichées comme du texte'
);

echo PHP_EOL . "--- Droits sur les tickets ---" . PHP_EOL;

check($page['status'] === 200, 'Alice voit son propre ticket');

$bobCookie = login_as($bob, $password);
$page = request('GET', '/ticket.php?id=' . $ticketId, [], $bobCookie);
check($page['status'] === 403, 'Bob ne voit pas le ticket d\'Alice (403)');

$list = request('GET', '/tickets.php', [], $bobCookie);
check(!str_contains($list['body'], '#' . $ticketId . ' '), 'Bob ne voit pas le ticket d\'Alice dans sa liste');

$page = request('GET', '/ticket.php?id=' . $ticketId, [], $aliceCookie);
$response = request('POST', '/ticket.php?id=' . $ticketId, [
    'csrf_token' => csrf_from($page['body']), 'status' => 'ferme'
], $aliceCookie);
check($response['status'] === 403, 'Alice ne peut pas modifier le statut (403)');

$techCookie = login_as($tech, $password);
$page = request('GET', '/ticket.php?id=' . $ticketId, [], $techCookie);
check($page['status'] === 200, 'Le technicien voit le ticket d\'Alice');

$response = request('POST', '/ticket.php?id=' . $ticketId, [
    'csrf_token' => csrf_from($page['body']), 'status' => 'en_cours'
], $techCookie);
$page = request('GET', '/ticket.php?id=' . $ticketId, [], $techCookie);
check(
    $response['status'] === 302 && str_contains($page['body'], 'mis à jour') && str_contains($page['body'], 'En cours'),
    'Le technicien modifie le statut (message de confirmation affiché)'
);

$response = request('POST', '/ticket.php?id=' . $ticketId, ['status' => 'ferme']);
check($response['status'] === 302 && str_contains($response['location'], 'login.php'), 'Modification sans être connecté : redirection vers login.php');

$response = request('GET', '/logout.php', [], $techCookie);
check($response['status'] === 405, 'Déconnexion par GET refusée (405)');

$pdo->prepare('DELETE FROM tickets WHERE user_id IN (:a, :b, :c)')->execute(['a' => $ids[0], 'b' => $ids[1], 'c' => $ids[2]]);
$pdo->prepare('DELETE FROM users WHERE id IN (:a, :b, :c)')->execute(['a' => $ids[0], 'b' => $ids[1], 'c' => $ids[2]]);
