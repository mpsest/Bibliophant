<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../database/User.php';
requireAdmin();

$userModel = new User();
$message = '';

if (isset($_GET['delete']) && (int) $_GET['delete'] !== (int) $_SESSION['user']['id']) {
    $result = $userModel->delete((int) $_GET['delete']);
    if ($result['status'] === 'success') {
        header('Location: users.php');
        exit;
    }
    $message = $result['data'];
}

$result = $userModel->read();
$users = $result['status'] === 'success' ? $result['data'] : [];
?>
<?php include __DIR__ . '/header.php'; ?>
<div class="page-title">
    <h1 class="h2 mb-0">Users</h1>
    <a class="btn btn-primary" href="user_form.php">Add User</a>
</div>
<?php if ($message): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<div class="content-panel">
    <table class="table table-hover align-middle">
        <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Type</th>
            <th class="text-end">Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user->name) ?></td>
                <td><?= htmlspecialchars($user->email) ?></td>
                <td><span class="badge text-bg-secondary"><?= htmlspecialchars($user->user_type) ?></span></td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" href="user_form.php?id=<?= $user->id ?>">Edit</a>
                    <?php if ((int) $user->id !== (int) $_SESSION['user']['id']): ?>
                        <a class="btn btn-sm btn-outline-danger" href="users.php?delete=<?= $user->id ?>" onclick="return confirm('Delete this user?')">Delete</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/footer.php'; ?>
