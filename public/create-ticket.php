<?php

require_once __DIR__ . '/../autoload.php';

use App\Controllers\TicketController;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;

$controller = new TicketController(
    new TicketService(
        new TicketRepository(),
        new UserRepository()
    )
);

$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $controller->create($_POST);
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau ticket - Helpdesk</title>
</head>
<body>
    <h1>Nouveau ticket</h1>

    <?php if ($result !== null && $result['success']): ?>
        <p>Ticket #<?= e((string) $result['data']) ?> créé.</p>
    <?php elseif ($result !== null): ?>
        <p>Erreur : <?= e($result['error']) ?></p>
    <?php endif; ?>

    <form method="post">
        <p>
            <label>Titre<br>
                <input type="text" name="title" value="<?= e($_POST['title'] ?? '') ?>">
            </label>
        </p>
        <p>
            <label>Description<br>
                <textarea name="description"><?= e($_POST['description'] ?? '') ?></textarea>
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
        <p>
            <label>Identifiant de l'utilisateur<br>
                <input type="number" name="user_id" value="<?= e($_POST['user_id'] ?? '1') ?>">
            </label>
        </p>
        <button type="submit">Créer le ticket</button>
    </form>
</body>
</html>