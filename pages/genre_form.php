<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../database/Genre.php';
requireLogin();

$genreModel = new Genre();
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$error = '';
$genre = (object) ['name' => ''];

if ($id) {
    $result = $genreModel->read($id);
    if ($result['status'] === 'success' && count($result['data']) > 0) {
        $genre = $result['data'][0];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($id) {
        $result = $genreModel->update($id, trim($_POST['name']));
    } else {
        $result = $genreModel->create(trim($_POST['name']));
    }

    if ($result['status'] === 'success') {
        header('Location: genres.php');
        exit;
    }

    $error = $result['data'];
}
?>
<?php include __DIR__ . '/header.php'; ?>
<div class="page-title">
    <h1 class="h2 mb-0"><?= $id ? 'Edit Genre' : 'Add Genre' ?></h1>
    <a class="btn btn-outline-secondary" href="genres.php">Back</a>
</div>
<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<div class="content-panel">
    <form method="post">
        <div class="mb-3">
            <label class="form-label" for="name">Name</label>
            <input class="form-control" id="name" name="name" value="<?= htmlspecialchars($genre->name) ?>" required>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Save</button>
            <a class="btn btn-outline-secondary" href="genres.php">Cancel</a>
        </div>
    </form>
</div>
<?php include __DIR__ . '/footer.php'; ?>
