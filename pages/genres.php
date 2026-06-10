<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../database/Genre.php';
requireLogin();

$genreModel = new Genre();
$message = '';

if (isset($_GET['delete'])) {
    $result = $genreModel->delete((int) $_GET['delete']);
    if ($result['status'] === 'success') {
        header('Location: genres.php');
        exit;
    }
    $message = $result['data'];
}

$result = $genreModel->read();
$genres = $result['status'] === 'success' ? $result['data'] : [];
?>
<?php include __DIR__ . '/header.php'; ?>
<div class="page-title">
    <h1 class="h2 mb-0">Genres</h1>
    <a class="btn btn-primary" href="genre_form.php">Add Genre</a>
</div>
<?php if ($message): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<div class="content-panel">
    <table class="table table-hover align-middle">
        <thead>
        <tr>
            <th>Name</th>
            <th class="text-end">Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($genres as $genre): ?>
            <tr>
                <td>
                    <a class="genre-book-link" href="books.php?genre=<?= $genre->id ?>">
                        <?= htmlspecialchars($genre->name) ?>
                    </a>
                </td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" href="books.php?genre=<?= $genre->id ?>">View Books</a>
                    <a class="btn btn-sm btn-outline-secondary" href="genre_form.php?id=<?= $genre->id ?>">Edit</a>
                    <a class="btn btn-sm btn-outline-danger" href="genres.php?delete=<?= $genre->id ?>" onclick="return confirm('Delete this genre?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/footer.php'; ?>
