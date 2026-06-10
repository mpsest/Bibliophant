<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../database/User.php';
requireAdmin();

$userModel = new User();
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$error = '';
$user = (object) ['name' => '', 'email' => '', 'user_type' => 'user'];

if ($id) {
    $result = $userModel->read($id);
    if ($result['status'] === 'success' && count($result['data']) > 0) {
        $user = $result['data'][0];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userType = $_POST['user_type'] === 'admin' ? 'admin' : 'user';

    if ($id) {
        $result = $userModel->update(
            $id,
            trim($_POST['name']),
            trim($_POST['email']),
            $userType,
            $_POST['password'] ?? ''
        );
    } else {
        $result = $userModel->create(
            trim($_POST['name']),
            trim($_POST['email']),
            $_POST['password'] ?? '',
            $userType
        );
    }

    if ($result['status'] === 'success') {
        header('Location: users.php');
        exit;
    }

    $error = $result['data'];
}
?>
<?php include __DIR__ . '/header.php'; ?>
<div class="page-title">
    <h1 class="h2 mb-0"><?= $id ? 'Edit User' : 'Add User' ?></h1>
    <a class="btn btn-outline-secondary" href="users.php">Back</a>
</div>
<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<div class="content-panel">
    <form method="post">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="name">Name</label>
                <input class="form-control" id="name" name="name" value="<?= htmlspecialchars($user->name) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" id="email" name="email" type="email" value="<?= htmlspecialchars($user->email) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="password">Password</label>
                <input class="form-control" id="password" name="password" type="password" <?= $id ? '' : 'required' ?>>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="user_type">User Type</label>
                <select class="form-select" id="user_type" name="user_type">
                    <option value="user" <?= $user->user_type === 'user' ? 'selected' : '' ?>>User</option>
                    <option value="admin" <?= $user->user_type === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Save</button>
            <a class="btn btn-outline-secondary" href="users.php">Cancel</a>
        </div>
    </form>
</div>
<?php include __DIR__ . '/footer.php'; ?>
