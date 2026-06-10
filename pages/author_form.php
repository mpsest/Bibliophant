<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../database/Author.php';
requireLogin();

$authorModel = new Author();
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$error = '';
$author = (object) ['name' => '', 'country' => ''];

if ($id) {
    $result = $authorModel->read($id);
    if ($result['status'] === 'success' && count($result['data']) > 0) {
        $author = $result['data'][0];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($id) {
        $result = $authorModel->update($id, trim($_POST['name']), trim($_POST['country']));
    } else {
        $result = $authorModel->create(trim($_POST['name']), trim($_POST['country']));
    }

    if ($result['status'] === 'success') {
        header('Location: authors.php');
        exit;
    }

    $error = $result['data'];
}
?>
<?php include __DIR__ . '/header.php'; ?>
<div class="page-title">
    <h1 class="h2 mb-0"><?= $id ? 'Edit Author' : 'Add Author' ?></h1>
    <a class="btn btn-outline-secondary" href="authors.php">Back</a>
</div>
<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<div class="content-panel">
    <form method="post">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="name">Name</label>
                <input class="form-control" id="name" name="name" value="<?= htmlspecialchars($author->name) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="country">Country</label>
                <input class="form-control" id="country" name="country" value="<?= htmlspecialchars($author->country) ?>" required>
            </div>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Save</button>
            <a class="btn btn-outline-secondary" href="authors.php">Cancel</a>
        </div>
    </form>
</div>
<?php include __DIR__ . '/footer.php'; ?>
