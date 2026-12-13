<?php

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/security.php';

use App\Controllers\TicketController;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;

allow_methods(['GET']);

$controller = new TicketController(
    new TicketService(
        new TicketRepository(),
        new UserRepository()
    )
);

$tickets = $controller->list($_SESSION['user'])['data'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tickets - Helpdesk</title>
</head>
<body>
    <?php require __DIR__ . '/../templates/nav.php'; ?>

    <h1>Tickets</h1>

    <?php if ($tickets === []): ?>
        <p>Aucun ticket.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($tickets as $ticket): ?>
                <li>
                    <a href="/ticket.php?id=<?= (int) $ticket['id'] ?>">
                        #<?= (int) $ticket['id'] ?> – <?= e($ticket['title']) ?>
                    </a>
                    (<?= e($ticket['status']) ?>)
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
