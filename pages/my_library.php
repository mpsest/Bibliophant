<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../database/UserBook.php';
requireLogin();

$userBookModel = new UserBook();
$message = '';
$messageType = 'success';
$activeList = $_GET['list'] ?? 'all';

if (!in_array($activeList, ['all', 'read', 'want_to_read'], true)) {
    $activeList = 'all';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookId = (int) ($_POST['book_id'] ?? 0);
    $action = $_POST['action'] ?? 'save';

    if ($bookId < 1) {
        $message = 'Please choose a valid book.';
        $messageType = 'danger';
    } elseif ($action === 'remove') {
        $result = $userBookModel->remove(currentUserId(), $bookId);
        $message = $result['status'] === 'success' ? 'Book removed from your library.' : $result['data'];
        $messageType = $result['status'] === 'success' ? 'success' : 'danger';
    } else {
        $status = $_POST['status'] ?? 'want_to_read';
        $rating = isset($_POST['rating']) && $_POST['rating'] !== '' ? (int) $_POST['rating'] : null;
        $comments = $_POST['comments'] ?? '';
        $result = $userBookModel->save(currentUserId(), $bookId, $status, $rating, $comments, true);
        $message = $result['status'] === 'success' ? 'Your book details were updated.' : $result['data'];
        $messageType = $result['status'] === 'success' ? 'success' : 'danger';
    }
}

$statusFilter = $activeList === 'all' ? null : $activeList;
$result = $userBookModel->readByUser(currentUserId(), $statusFilter);
$books = $result['status'] === 'success' ? $result['data'] : [];

if ($result['status'] !== 'success' && $message === '') {
    $message = $result['data'];
    $messageType = 'danger';
}

$counts = $userBookModel->countsByUser(currentUserId());
?>
<?php include __DIR__ . '/header.php'; ?>
<div class="page-title">
    <div>
        <h1 class="h2 mb-1">My Library</h1>
        <p class="text-muted mb-0">Track books you have read and books you want to read.</p>
    </div>
    <a class="btn btn-primary" href="books.php">Browse Books</a>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<div class="library-tabs" aria-label="Reading lists">
    <a class="<?= $activeList === 'all' ? 'active' : '' ?>" href="my_library.php">
        All <span><?= $counts['read'] + $counts['want_to_read'] ?></span>
    </a>
    <a class="<?= $activeList === 'read' ? 'active' : '' ?>" href="my_library.php?list=read">
        Read <span><?= $counts['read'] ?></span>
    </a>
    <a class="<?= $activeList === 'want_to_read' ? 'active' : '' ?>" href="my_library.php?list=want_to_read">
        Want to Read <span><?= $counts['want_to_read'] ?></span>
    </a>
</div>

<?php if (!$books): ?>
    <div class="content-panel empty-library">
        <h2 class="h5">No books in this list yet</h2>
        <p class="text-muted">Browse the catalogue to start building your personal library.</p>
        <a class="btn btn-primary" href="books.php">Browse Books</a>
    </div>
<?php else: ?>
    <div class="library-grid">
        <?php foreach ($books as $book): ?>
            <article class="library-card">
                <div class="library-card-summary">
                    <?php if ($book->cover_image): ?>
                        <img class="library-cover" src="../<?= htmlspecialchars($book->cover_image) ?>" alt="Cover of <?= htmlspecialchars($book->name) ?>">
                    <?php else: ?>
                        <span class="library-cover"></span>
                    <?php endif; ?>
                    <div class="library-card-content">
                        <h2><?= htmlspecialchars($book->name) ?></h2>
                        <p class="library-author"><?= htmlspecialchars($book->author_name) ?></p>
                        <p class="library-genre"><?= htmlspecialchars($book->genre_name) ?></p>
                        <?php if ($book->rating): ?>
                        <p class="book-rating" aria-label="<?= (int) $book->rating ?> out of 5 stars">
                            <?= str_repeat('&#9733;', (int) $book->rating) ?><span><?= str_repeat('&#9733;', 5 - (int) $book->rating) ?></span>
                        </p>
                        <?php else: ?>
                            <p class="book-rating book-rating-empty">Not rated</p>
                        <?php endif; ?>
                        <button
                            class="btn btn-outline-secondary btn-sm library-details-toggle"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#book-details-<?= $book->id ?>"
                            aria-expanded="false"
                            aria-controls="book-details-<?= $book->id ?>"
                        >
                            More info
                        </button>
                    </div>
                </div>
                <div class="collapse library-card-details" id="book-details-<?= $book->id ?>">
                    <form method="post" class="library-form">
                        <input type="hidden" name="book_id" value="<?= $book->id ?>">
                        <div>
                            <label class="form-label" for="status-<?= $book->id ?>">List</label>
                            <select class="form-select form-select-sm" id="status-<?= $book->id ?>" name="status">
                                <option value="want_to_read" <?= $book->status === 'want_to_read' ? 'selected' : '' ?>>Want to Read</option>
                                <option value="read" <?= $book->status === 'read' ? 'selected' : '' ?>>Read</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label" for="rating-<?= $book->id ?>">Rating</label>
                            <select class="form-select form-select-sm" id="rating-<?= $book->id ?>" name="rating">
                                <option value="">Not rated</option>
                                <?php for ($rating = 1; $rating <= 5; $rating++): ?>
                                    <option value="<?= $rating ?>" <?= (int) $book->rating === $rating ? 'selected' : '' ?>>
                                        <?= $rating ?> star<?= $rating === 1 ? '' : 's' ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="library-comments">
                            <label class="form-label" for="comments-<?= $book->id ?>">Comments</label>
                            <textarea
                                class="form-control"
                                id="comments-<?= $book->id ?>"
                                name="comments"
                                rows="3"
                                maxlength="5000"
                                placeholder="Add your notes about this book"
                            ><?= htmlspecialchars($book->comments ?? '') ?></textarea>
                        </div>
                        <div class="library-form-actions">
                            <button class="btn btn-primary btn-sm" name="action" value="save" type="submit">Update</button>
                            <button class="btn btn-outline-danger btn-sm" name="action" value="remove" type="submit">Remove</button>
                        </div>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/footer.php'; ?>
