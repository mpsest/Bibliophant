<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../database/Author.php';
requireLogin();

$authorModel = new Author();
$message = '';

if (isset($_GET['delete'])) {
    $result = $authorModel->delete((int) $_GET['delete']);
    if ($result['status'] === 'success') {
        header('Location: authors.php');
        exit;
    }
    $message = $result['data'];
}

$search = trim($_GET['q'] ?? '');
$result = $search !== '' ? $authorModel->search($search) : $authorModel->read();
$authors = $result['status'] === 'success' ? $result['data'] : [];
?>
<?php include __DIR__ . '/header.php'; ?>
<div class="page-title">
    <h1 class="h2 mb-0">Authors</h1>
    <a class="btn btn-primary" href="author_form.php">Add Author</a>
</div>
<?php if ($message): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<div class="content-panel">
    <form class="search-form mb-4" method="get" action="authors.php" role="search">
        <label class="visually-hidden" for="author-search">Search authors</label>
        <div class="input-group">
            <input
                class="form-control"
                id="author-search"
                name="q"
                type="search"
                value="<?= htmlspecialchars($search) ?>"
                placeholder="Search by name or country"
            >
            <button class="btn btn-primary" type="submit">Search</button>
            <?php if ($search !== ''): ?>
                <a class="btn btn-outline-secondary" href="authors.php">Clear</a>
            <?php endif; ?>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
            <tr>
                <th>Name</th>
                <th>Country</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!$authors): ?>
                <tr>
                    <td class="text-center text-muted py-4" colspan="3">
                        <?= $search !== '' ? 'No authors match your search.' : 'No authors registered yet.' ?>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($authors as $author): ?>
                    <tr>
                        <td><?= htmlspecialchars($author->name) ?></td>
                        <td><?= htmlspecialchars($author->country) ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-secondary" href="author_form.php?id=<?= $author->id ?>">Edit</a>
                            <a class="btn btn-sm btn-outline-danger" href="authors.php?delete=<?= $author->id ?>" onclick="return confirm('Delete this author?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
