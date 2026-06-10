<?php
require_once __DIR__ . '/Database.php';

class UserBook extends Database
{
    public function save($userId, $bookId, $status, $rating = null, $comments = null, $updateComments = false)
    {
        $status = $status === 'read' ? 'read' : 'want_to_read';
        $rating = $status === 'read' && $rating >= 1 && $rating <= 5 ? (int) $rating : null;

        if ($updateComments) {
            $comments = trim((string) $comments);
            $comments = $comments === '' ? null : $comments;
            $sql = "INSERT INTO user_book (user_id, book_id, status, rating, comments)
                    VALUES (?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        status = VALUES(status),
                        rating = VALUES(rating),
                        comments = VALUES(comments)";

            return $this->executeQuery(
                $sql,
                [(int) $userId, (int) $bookId, $status, $rating, $comments]
            );
        }

        $sql = "INSERT INTO user_book (user_id, book_id, status, rating)
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE status = VALUES(status), rating = VALUES(rating)";

        return $this->executeQuery(
            $sql,
            [(int) $userId, (int) $bookId, $status, $rating]
        );
    }

    public function remove($userId, $bookId)
    {
        return $this->executeQuery(
            "DELETE FROM user_book WHERE user_id = ? AND book_id = ?",
            [(int) $userId, (int) $bookId]
        );
    }

    public function readByUser($userId, $status = null)
    {
        $params = [(int) $userId];
        $statusClause = '';

        if (in_array($status, ['want_to_read', 'read'], true)) {
            $statusClause = ' AND user_book.status = ?';
            $params[] = $status;
        }

        $sql = "SELECT user_book.status, user_book.rating, user_book.comments, user_book.updated_at,
                       book.*, author.name AS author_name, Genre.name AS genre_name
                FROM user_book
                JOIN book ON book.id = user_book.book_id
                JOIN author ON author.id = book.author_id
                JOIN Genre ON Genre.id = book.genre_id
                WHERE user_book.user_id = ?" . $statusClause . "
                ORDER BY user_book.updated_at DESC, book.name";

        return $this->fetchQuery($sql, $params);
    }

    public function mapByUser($userId)
    {
        $result = $this->fetchQuery(
            "SELECT book_id, status, rating FROM user_book WHERE user_id = ?",
            [(int) $userId]
        );

        if ($result['status'] !== 'success') {
            return $result;
        }

        $map = [];
        foreach ($result['data'] as $item) {
            $map[(int) $item->book_id] = $item;
        }

        $result['data'] = $map;
        return $result;
    }

    public function countsByUser($userId)
    {
        $result = $this->fetchQuery(
            "SELECT
                SUM(status = 'read') AS read_total,
                SUM(status = 'want_to_read') AS want_total
             FROM user_book
             WHERE user_id = ?",
            [(int) $userId]
        );

        if ($result['status'] !== 'success' || !$result['data']) {
            return ['read' => 0, 'want_to_read' => 0];
        }

        return [
            'read' => (int) ($result['data'][0]->read_total ?? 0),
            'want_to_read' => (int) ($result['data'][0]->want_total ?? 0),
        ];
    }
}
