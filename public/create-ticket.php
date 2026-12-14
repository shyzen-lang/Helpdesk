<?php

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/security.php';

use App\Controllers\TicketController;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;

allow_methods(['GET', 'POST']);

$controller = new TicketController(
    new TicketService(
        new TicketRepository(),
        new UserRepository()
    )
);

$result = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $data = $_POST;
    $data['user_id'] = $_SESSION['user']['id'];
    $result = $controller->create($data);

    if ($result['success']) {
        require_once __DIR__ . '/../templates/helpers.php';
        flash('success', 'Le ticket #' . $result['data'] . ' a été créé.');
        header('Location: /ticket.php?id=' . $result['data']);
        exit;
    }

    $errors = $result['errors'];
}

$priorities = ['basse' => 'Basse', 'normale' => 'Normale', 'haute' => 'Haute', 'critique' => 'Critique'];

$pageTitle = 'Nouveau ticket';
require __DIR__ . '/../templates/header.php';
?>
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <h1 class="h3 mb-3">Nouveau ticket</h1>

        <?php if ($result !== null && !$result['success']): ?>
            <div class="alert alert-danger" role="alert"><?= e($result['error']) ?></div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body">
                <form method="post" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="title" class="form-label">Titre</label>
                        <input type="text" class="form-control<?= field_class($errors, 'title') ?>" id="title" name="title"
                               maxlength="180" required value="<?= e(old('title')) ?>"
                               <?= isset($errors['title']) ? 'aria-describedby="title-error"' : '' ?>>
                        <?= field_error($errors, 'title') ?>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control<?= field_class($errors, 'description') ?>" id="description" name="description"
                                  rows="5" required <?= isset($errors['description']) ? 'aria-describedby="description-error"' : 'aria-describedby="description-help"' ?>><?= e(old('description')) ?></textarea>
                        <?= field_error($errors, 'description') ?>
                        <div id="description-help" class="form-text">10 caractères minimum.</div>
                    </div>

                    <div class="mb-4">
                        <label for="priority" class="form-label">Priorité</label>
                        <select class="form-select<?= field_class($errors, 'priority') ?>" id="priority" name="priority">
                            <?php foreach ($priorities as $value => $label): ?>
                                <option value="<?= e($value) ?>" <?= old('priority', 'normale') === $value ? 'selected' : '' ?>>
                                    <?= e($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?= field_error($errors, 'priority') ?>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Créer le ticket</button>
                        <a href="/tickets.php" class="btn btn-outline-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>
