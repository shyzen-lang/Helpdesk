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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $data = $_POST;
    $data['user_id'] = $_SESSION['user']['id'];
    $result = $controller->create($data);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau ticket - Helpdesk</title>
</head>
<body>
    <?php require __DIR__ . '/../templates/nav.php'; ?>

    <h1>Nouveau ticket</h1>

    <?php if ($result !== null && $result['success']): ?>
        <p>Ticket #<?= e((string) $result['data']) ?> créé.</p>
    <?php elseif ($result !== null): ?>
        <p>Erreur : <?= e($result['error']) ?></p>
    <?php endif; ?>

    <form method="post">
        <?= csrf_field() ?>
        <p>
            <label>Titre<br>
                <input type="text" name="title" maxlength="180" required
                       value="<?= e(is_string($_POST['title'] ?? null) ? $_POST['title'] : '') ?>">
            </label>
        </p>
        <p>
            <label>Description<br>
                <textarea name="description" minlength="10" maxlength="5000" required><?= e(is_string($_POST['description'] ?? null) ? $_POST['description'] : '') ?></textarea>
            </label>
        </p>
        <p>
            <label>Priorité<br>
                <select name="priority">
                    <option value="basse">Basse</option>
                    <option value="normale" selected>Normale</option>
                    <option value="haute">Haute</option>
                    <option value="critique">Critique</option>
                </select>
            </label>
        </p>
        <button type="submit">Créer le ticket</button>
    </form>
</body>
</html>
