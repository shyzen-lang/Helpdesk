<?php

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../templates/helpers.php';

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
$error = null;
$ticket = null;

if (!$id) {
    http_response_code(400);
    $error = 'Identifiant de ticket invalide.';
} else {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_check();

        $update = $controller->changeStatusForUser($id, $_POST, $user);

        if ($update['success']) {
            flash('success', 'Le statut du ticket a été mis à jour.');
            header('Location: /ticket.php?id=' . $id);
            exit;
        }

        if ($update['code'] === 403) {
            http_response_code(403);
            $error = $update['error'];
        } else {
            flash('danger', $update['error']);
            header('Location: /ticket.php?id=' . $id);
            exit;
        }
    }

    if ($error === null) {
        $result = $controller->showForUser($id, $user);

        if ($result['success']) {
            $ticket = $result['data'];
        } else {
            http_response_code($result['code']);
            $error = $result['error'];
        }
    }
}

$statuses = ['ouvert' => 'Ouvert', 'en_cours' => 'En cours', 'en_attente' => 'En attente', 'ferme' => 'Fermé'];

$pageTitle = $ticket !== null ? 'Ticket #' . $ticket['id'] : 'Ticket';
require __DIR__ . '/../templates/header.php';
?>
<nav aria-label="Fil d'Ariane" class="mb-3">
    <a href="/tickets.php">&larr; Retour à la liste des tickets</a>
</nav>

<?php if ($error !== null): ?>
    <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
<?php else: ?>
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h3">Ticket #<?= (int) $ticket['id'] ?> – <?= e($ticket['title']) ?></h1>

            <p class="d-flex flex-wrap gap-2 align-items-center">
                <span>Priorité : <?= priority_badge($ticket['priority']) ?></span>
                <span>Statut : <?= status_badge($ticket['status']) ?></span>
            </p>

            <h2 class="h6 text-muted mt-4">Description</h2>
            <p><?= nl2br(e($ticket['description'])) ?></p>

            <p class="text-muted small mb-0">
                Créé le <?= e(date('d/m/Y à H:i', strtotime($ticket['created_at']))) ?>
                <?php if (!empty($ticket['updated_at'])): ?>
                    · Mis à jour le <?= e(date('d/m/Y à H:i', strtotime($ticket['updated_at']))) ?>
                <?php endif; ?>
            </p>
        </div>
    </div>

    <?php if ($service->isStaff($user)): ?>
        <div class="card shadow-sm mt-3">
            <div class="card-body">
                <h2 class="h5">Modifier le statut</h2>
                <form method="post" class="row g-2 align-items-end">
                    <?= csrf_field() ?>
                    <div class="col-12 col-sm-auto">
                        <label for="status" class="form-label">Nouveau statut</label>
                        <select class="form-select" id="status" name="status">
                            <?php foreach ($statuses as $value => $label): ?>
                                <option value="<?= e($value) ?>"><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-sm-auto">
                        <button type="submit" class="btn btn-primary">Modifier</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/../templates/footer.php'; ?>
