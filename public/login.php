<?php

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../config/security.php';

use App\Controllers\AuthController;
use App\Repositories\UserRepository;
use App\Services\AuthService;

allow_methods(['GET', 'POST']);

$controller = new AuthController(
    new AuthService(new UserRepository())
);

$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $result = $controller->login($_POST);

    if ($result['success']) {
        header('Location: /tickets.php');
        exit;
    }
}

$pageTitle = 'Connexion';
require __DIR__ . '/../templates/header.php';
?>
<div class="row justify-content-center">
    <div class="col-12 col-sm-10 col-md-6 col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-4 text-center">Connexion</h1>

                <?php if ($result !== null && !$result['success']): ?>
                    <div class="alert alert-danger" role="alert"><?= e($result['error']) ?></div>
                <?php endif; ?>

                <form method="post" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="email" class="form-label">Adresse e-mail</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?= e(old('email')) ?>" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>
