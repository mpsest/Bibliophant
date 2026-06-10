<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../database/Book.php';
require_once __DIR__ . '/../database/Author.php';
require_once __DIR__ . '/../database/Genre.php';
require_once __DIR__ . '/../database/UserBook.php';
requireLogin();

$bookModel = new Book();
$authorModel = new Author();
$genreModel = new Genre();
$userBookModel = new UserBook();
$libraryCounts = $userBookModel->countsByUser(currentUserId());

$latestResult = $bookModel->latest();
$latestBooks = $latestResult['status'] === 'success' ? $latestResult['data'] : [];
?>
<?php include __DIR__ . '/header.php'; ?>
<div class="page-title">
    <div>
        <h1 class="h2 mb-1">Dashboard</h1>
        <p class="text-muted mb-0">Library overview.</p>
    </div>
    <a class="btn btn-primary" href="book_form.php">New Book</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-box"><span>Books</span><strong><?= $bookModel->countAll() ?></strong></div>
    </div>
    <div class="col-md-4">
        <div class="stat-box"><span>Authors</span><strong><?= $authorModel->countAll() ?></strong></div>
    </div>
    <div class="col-md-4">
        <div class="stat-box"><span>Genres</span><strong><?= $genreModel->countAll() ?></strong></div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <a class="stat-box stat-box-link" href="my_library.php?list=read">
            <span>Books I Have Read</span>
            <strong><?= $libraryCounts['read'] ?></strong>
        </a>
    </div>
    <div class="col-md-6">
        <a class="stat-box stat-box-link" href="my_library.php?list=want_to_read">
            <span>Books I Want to Read</span>
            <strong><?= $libraryCounts['want_to_read'] ?></strong>
        </a>
    </div>
</div>

<div class="content-panel">
    <h2 class="h5 mb-3">Latest Books</h2>
    <?php if (!$latestBooks): ?>
        <p class="text-muted mb-0">No books registered yet.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                <tr>
                    <th>Cover</th>
                    <th>Name</th>
                    <th>Author</th>
                    <th>Genre</th>
                    <th>Year</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($latestBooks as $book): ?>
                    <tr>
                        <td>
                            <?php if ($book->cover_image): ?>
                                <img class="book-cover" src="../<?= htmlspecialchars($book->cover_image) ?>" alt="Cover">
                            <?php else: ?>
                                <span class="book-cover d-inline-block"></span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($book->name) ?></td>
                        <td><?= htmlspecialchars($book->author_name) ?></td>
                        <td><?= htmlspecialchars($book->genre_name) ?></td>
                        <td><?= htmlspecialchars($book->year) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/footer.php'; ?>
