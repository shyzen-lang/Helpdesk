<?php

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/security.php';

use App\Controllers\TicketController;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;

allow_methods(['GET', 'POST']);

$service = new TicketService(
    new TicketRepository(),
    new UserRepository()
);
$controller = new TicketController($service);
$user = $_SESSION['user'];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if (!$id) {
    http_response_code(400);
    exit('Identifiant de ticket invalide.');
}

$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $update = $controller->changeStatusForUser($id, $_POST, $user);
    $message = $update['success'] ? 'Statut mis à jour.' : $update['error'];

    if (!$update['success'] && $update['code'] === 403) {
        http_response_code(403);
    }
}

$result = $controller->showForUser($id, $user);

if (!$result['success']) {
    http_response_code($result['code']);
    exit(e($result['error']));
}

$ticket = $result['data'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ticket #<?= (int) $ticket['id'] ?> - Helpdesk</title>
</head>
<body>
    <?php require __DIR__ . '/../templates/nav.php'; ?>

    <h1>Ticket #<?= (int) $ticket['id'] ?> – <?= e($ticket['title']) ?></h1>

    <?php if ($message !== null): ?>
        <p><?= e($message) ?></p>
    <?php endif; ?>

    <p><?= nl2br(e($ticket['description'])) ?></p>
    <p>Priorité : <?= e($ticket['priority']) ?> · Statut : <?= e($ticket['status']) ?></p>

    <?php if ($service->isStaff($user)): ?>
        <form method="post">
            <?= csrf_field() ?>
            <label>Nouveau statut
                <select name="status">
                    <option value="ouvert">Ouvert</option>
                    <option value="en_cours">En cours</option>
                    <option value="en_attente">En attente</option>
                    <option value="ferme">Fermé</option>
                </select>
            </label>
            <button type="submit">Modifier</button>
        </form>
    <?php endif; ?>
</body>
</html>
