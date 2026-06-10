<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../database/Book.php';
require_once __DIR__ . '/../database/Author.php';
require_once __DIR__ . '/../database/Genre.php';
requireLogin();

$bookModel = new Book();
$authorModel = new Author();
$genreModel = new Genre();
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$error = '';
$book = (object) [
    'name' => '',
    'numberOfPages' => '',
    'year' => '',
    'cover_image' => '',
    'author_id' => '',
    'genre_id' => '',
];

if ($id) {
    $result = $bookModel->read($id);
    if ($result['status'] === 'success' && count($result['data']) > 0) {
        $book = $result['data'][0];
    }
}

$authorsResult = $authorModel->read();
$genresResult = $genreModel->read();
$authors = $authorsResult['status'] === 'success' ? $authorsResult['data'] : [];
$genres = $genresResult['status'] === 'success' ? $genresResult['data'] : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $coverPath = $book->cover_image ?? '';

    if (!empty($_FILES['cover_image']['name'])) {
        $extension = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($extension, $allowedExtensions, true)) {
            $fileName = uniqid('cover_', true) . '.' . $extension;
            $coverPath = 'uploads/' . $fileName;
            move_uploaded_file($_FILES['cover_image']['tmp_name'], dirname(__DIR__) . '/' . $coverPath);
        }
    }

    if ($id) {
        $result = $bookModel->update(
            $id,
            trim($_POST['name']),
            (int) $_POST['numberOfPages'],
            (int) $_POST['year'],
            $coverPath,
            (int) $_POST['author_id'],
            (int) $_POST['genre_id']
        );
    } else {
        $result = $bookModel->create(
            trim($_POST['name']),
            (int) $_POST['numberOfPages'],
            (int) $_POST['year'],
            $coverPath,
            (int) $_POST['author_id'],
            (int) $_POST['genre_id']
        );
    }

    if ($result['status'] === 'success') {
        header('Location: books.php');
        exit;
    }

    $error = $result['data'];
}
?>
<?php include __DIR__ . '/header.php'; ?>
<div class="page-title">
    <h1 class="h2 mb-0"><?= $id ? 'Edit Book' : 'Add Book' ?></h1>
    <a class="btn btn-outline-secondary" href="books.php">Back</a>
</div>
<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<div class="content-panel">
    <form method="post" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="name">Name</label>
                <input class="form-control" id="name" name="name" value="<?= htmlspecialchars($book->name) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="numberOfPages">Number of Pages</label>
                <input class="form-control" id="numberOfPages" name="numberOfPages" type="number" min="1" value="<?= htmlspecialchars($book->numberOfPages) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="year">Year</label>
                <input class="form-control" id="year" name="year" type="number" min="-3000" max="2100" value="<?= htmlspecialchars($book->year) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="author_id">Author</label>
                <select class="form-select" id="author_id" name="author_id" required>
                    <option value="">Choose an author</option>
                    <?php foreach ($authors as $author): ?>
                        <option value="<?= $author->id ?>" <?= (int) $book->author_id === (int) $author->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($author->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="genre_id">Genre</label>
                <select class="form-select" id="genre_id" name="genre_id" required>
                    <option value="">Choose a genre</option>
                    <?php foreach ($genres as $genre): ?>
                        <option value="<?= $genre->id ?>" <?= (int) $book->genre_id === (int) $genre->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($genre->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="cover_image">Cover Image</label>
                <input class="form-control" id="cover_image" name="cover_image" type="file" accept=".jpg,.jpeg,.png,.webp">
                <?php if (!empty($book->cover_image)): ?>
                    <small class="text-muted">Current image: <?= htmlspecialchars($book->cover_image) ?></small>
                <?php endif; ?>
            </div>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Save</button>
            <a class="btn btn-outline-secondary" href="books.php">Cancel</a>
        </div>
    </form>
</div>
<?php include __DIR__ . '/footer.php'; ?>
