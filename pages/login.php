<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../database/User.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userModel = new User();
    $user = $userModel->findByEmail(trim($_POST['email'] ?? ''));

    if ($user && password_verify($_POST['password'] ?? '', $user->password)) {
        $_SESSION['user'] = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'user_type' => $user->user_type,
        ];
        header('Location: index.php');
        exit;
    }

    $error = 'Invalid email or password.';
}
?>
<?php include __DIR__ . '/header.php'; ?>
<div class="login-layout">
    <div class="login-logo-panel">
        <img src="../assets/images/bibliophant2.png" alt="Bibliophant logo">
    </div>
    <div class="content-panel login-panel">
        <div class="login-form-content">
            <h1 class="h3 mb-4">Login</h1>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control" id="email" name="email" type="email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control" id="password" name="password" type="password" required>
                </div>
                <button class="btn btn-primary w-100" type="submit">Login</button>
            </form>
            <p class="text-muted small mt-3 mb-0">Default account: admin@books.test / admin123</p>
        </div>
    </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>

use User;
