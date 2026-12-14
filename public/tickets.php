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

$pageTitle = 'Tickets';
require __DIR__ . '/../templates/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Tickets</h1>
    <a href="/create-ticket.php" class="btn btn-primary">Nouveau ticket</a>
</div>

<?php if ($tickets === []): ?>
    <div class="alert alert-info">Aucun ticket pour le moment.</div>
<?php else: ?>
    <div class="table-responsive bg-white rounded shadow-sm">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Titre</th>
                    <th scope="col">Priorité</th>
                    <th scope="col">Statut</th>
                    <th scope="col">Créé le</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $ticket): ?>
                    <tr>
                        <td><?= (int) $ticket['id'] ?></td>
                        <td>
                            <a href="/ticket.php?id=<?= (int) $ticket['id'] ?>"><?= e($ticket['title']) ?></a>
                        </td>
                        <td><?= priority_badge($ticket['priority']) ?></td>
                        <td><?= status_badge($ticket['status']) ?></td>
                        <td class="text-nowrap"><?= e(date('d/m/Y H:i', strtotime($ticket['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../templates/footer.php'; ?>
