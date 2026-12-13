<?php

require_once __DIR__ . '/../autoload.php';

use App\Controllers\AuthController;
use App\Repositories\UserRepository;
use App\Services\AuthService;

require_once __DIR__ . '/../config/session.php';

$controller = new AuthController(
    new AuthService(new UserRepository())
);

$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $controller->login($_POST);

    if ($result['success']) {
        header('Location: create-ticket.php');
        exit;
    }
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
    <title>Connexion - Helpdesk</title>
</head>
<body>
    <h1>Connexion</h1>

    <?php if ($result !== null && !$result['success']): ?>
        <p>Erreur : <?= e($result['error']) ?></p>
    <?php endif; ?>

    <form method="post">
        <p>
            <label>Adresse e-mail<br>
                <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
            </label>
        </p>
        <p>
            <label>Mot de passe<br>
                <input type="password" name="password" required>
            </label>
        </p>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>