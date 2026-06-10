<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../database/Book.php';
require_once __DIR__ . '/../database/Genre.php';
require_once __DIR__ . '/../database/UserBook.php';
requireLogin();

$bookModel = new Book();
$genreModel = new Genre();
$userBookModel = new UserBook();
$message = '';
$messageType = 'danger';
$genreId = isset($_GET['genre']) ? (int) $_GET['genre'] : 0;
$selectedGenre = null;

if ($genreId > 0) {
    $genreResult = $genreModel->read($genreId);
    if ($genreResult['status'] === 'success' && $genreResult['data']) {
        $selectedGenre = $genreResult['data'][0];
    } else {
        $genreId = 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookId = (int) ($_POST['book_id'] ?? 0);
    $status = $_POST['status'] ?? 'want_to_read';
    $rating = isset($_POST['rating']) && $_POST['rating'] !== '' ? (int) $_POST['rating'] : null;
    $result = $userBookModel->save(currentUserId(), $bookId, $status, $rating);
    $message = $result['status'] === 'success' ? 'Book saved to your library.' : $result['data'];
    $messageType = $result['status'] === 'success' ? 'success' : 'danger';
}

if (isset($_GET['delete'])) {
    $result = $bookModel->delete((int) $_GET['delete']);
    if ($result['status'] === 'success') {
        header('Location: books.php');
        exit;
    }
    $message = $result['data'];
}

$search = trim($_GET['q'] ?? '');
if ($genreId > 0) {
    $result = $bookModel->readByGenre($genreId, $search);
} else {
    $result = $search !== '' ? $bookModel->search($search) : $bookModel->read();
}
$books = $result['status'] === 'success' ? $result['data'] : [];
$trackingResult = $userBookModel->mapByUser(currentUserId());
$trackedBooks = $trackingResult['status'] === 'success' ? $trackingResult['data'] : [];
?>
<?php include __DIR__ . '/header.php'; ?>
<div class="page-title">
    <div>
        <h1 class="h2 mb-0">Books</h1>
        <?php if ($selectedGenre): ?>
            <p class="text-muted mb-0">Genre: <?= htmlspecialchars($selectedGenre->name) ?></p>
        <?php endif; ?>
    </div>
    <a class="btn btn-primary" href="book_form.php">Add Book</a>
</div>
<?php if ($message): ?>
    <div class="alert alert-<?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<div class="content-panel">
    <form class="search-form mb-4" method="get" action="books.php" role="search">
        <label class="visually-hidden" for="book-search">Search books</label>
        <?php if ($genreId > 0): ?>
            <input type="hidden" name="genre" value="<?= $genreId ?>">
        <?php endif; ?>
        <div class="input-group">
            <input
                class="form-control"
                id="book-search"
                name="q"
                type="search"
                value="<?= htmlspecialchars($search) ?>"
                placeholder="Search by title, author, genre, or year"
            >
            <button class="btn btn-primary" type="submit">Search</button>
            <?php if ($search !== '' || $genreId > 0): ?>
                <a
                    class="btn btn-outline-secondary"
                    href="<?= $genreId > 0 && $search !== '' ? 'books.php?genre=' . $genreId : 'books.php' ?>"
                >
                    <?= $search !== '' ? 'Clear Search' : 'All Books' ?>
                </a>
            <?php endif; ?>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
            <tr>
                <th>Cover</th>
                <th>Name</th>
                <th>Pages</th>
                <th>Year</th>
                <th>Author</th>
                <th>Genre</th>
                <th>My List</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php if (!$books): ?>
                <tr>
                    <td class="text-center text-muted py-4" colspan="8">
                        <?php if ($search !== ''): ?>
                            No books match your search.
                        <?php elseif ($selectedGenre): ?>
                            No books are registered in this genre.
                        <?php else: ?>
                            No books registered yet.
                        <?php endif; ?>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($books as $book): ?>
                <tr>
                    <td>
                        <?php if ($book->cover_image): ?>
                            <img class="book-cover" src="../<?= htmlspecialchars($book->cover_image) ?>" alt="Cover">
                        <?php else: ?>
                            <span class="book-cover d-inline-block"></span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($book->name) ?></td>
                    <td><?= htmlspecialchars($book->numberOfPages) ?></td>
                    <td><?= htmlspecialchars($book->year) ?></td>
                    <td><?= htmlspecialchars($book->author_name) ?></td>
                    <td><?= htmlspecialchars($book->genre_name) ?></td>
                    <td>
                        <?php $tracking = $trackedBooks[(int) $book->id] ?? null; ?>
                        <form method="post" class="book-tracking-form">
                            <input type="hidden" name="book_id" value="<?= $book->id ?>">
                            <select class="form-select form-select-sm" name="status" aria-label="Reading status for <?= htmlspecialchars($book->name) ?>">
                                <option value="want_to_read" <?= $tracking && $tracking->status === 'want_to_read' ? 'selected' : '' ?>>Want to Read</option>
                                <option value="read" <?= $tracking && $tracking->status === 'read' ? 'selected' : '' ?>>Read</option>
                            </select>
                            <select class="form-select form-select-sm" name="rating" aria-label="Rating for <?= htmlspecialchars($book->name) ?>">
                                <option value="">Rating</option>
                                <?php for ($rating = 1; $rating <= 5; $rating++): ?>
                                    <option value="<?= $rating ?>" <?= $tracking && (int) $tracking->rating === $rating ? 'selected' : '' ?>><?= $rating ?>/5</option>
                                <?php endfor; ?>
                            </select>
                            <button class="btn btn-sm btn-primary" type="submit"><?= $tracking ? 'Update' : 'Add' ?></button>
                        </form>
                    </td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-secondary" href="book_form.php?id=<?= $book->id ?>">Edit</a>
                        <a class="btn btn-sm btn-outline-danger" href="books.php?delete=<?= $book->id ?>" onclick="return confirm('Delete this book?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
