<?php
require_once __DIR__ . '/Database.php';

class Book extends Database
{
    public function create($name, $numberOfPages, $year, $coverImage, $authorId, $genreId)
    {
        $sql = "INSERT INTO book (name, numberOfPages, year, cover_image, author_id, genre_id)
                VALUES (?, ?, ?, ?, ?, ?)";
        return $this->executeQuery($sql, [$name, $numberOfPages, $year, $coverImage, $authorId, $genreId]);
    }

    public function update($id, $name, $numberOfPages, $year, $coverImage, $authorId, $genreId)
    {
        $sql = "UPDATE book
                SET name = ?, numberOfPages = ?, year = ?, cover_image = ?, author_id = ?, genre_id = ?
                WHERE id = ?";
        return $this->executeQuery($sql, [$name, $numberOfPages, $year, $coverImage, $authorId, $genreId, $id]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM book WHERE id = ?";
        return $this->executeQuery($sql, [$id]);
    }

    public function read($id = null)
    {
        if ($id) {
            $sql = "SELECT * FROM book WHERE id = ?";
            return $this->fetchQuery($sql, [$id]);
        }

        $sql = "SELECT book.*, author.name AS author_name, Genre.name AS genre_name
                FROM book
                JOIN author ON author.id = book.author_id
                JOIN Genre ON Genre.id = book.genre_id
                ORDER BY book.name";
        return $this->fetchQuery($sql);
    }

    public function search($term)
    {
        $sql = "SELECT book.*, author.name AS author_name, Genre.name AS genre_name
                FROM book
                JOIN author ON author.id = book.author_id
                JOIN Genre ON Genre.id = book.genre_id
                WHERE book.name LIKE ?
                   OR author.name LIKE ?
                   OR Genre.name LIKE ?
                   OR CAST(book.year AS CHAR) LIKE ?
                ORDER BY book.name";
        $searchTerm = '%' . $term . '%';

        return $this->fetchQuery($sql, [
            $searchTerm,
            $searchTerm,
            $searchTerm,
            $searchTerm
        ]);
    }

    public function readByGenre($genreId, $term = '')
    {
        $params = [(int) $genreId];
        $searchClause = '';

        if ($term !== '') {
            $searchTerm = '%' . $term . '%';
            $searchClause = " AND (
                book.name LIKE ?
                OR author.name LIKE ?
                OR CAST(book.year AS CHAR) LIKE ?
            )";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        $sql = "SELECT book.*, author.name AS author_name, Genre.name AS genre_name
                FROM book
                JOIN author ON author.id = book.author_id
                JOIN Genre ON Genre.id = book.genre_id
                WHERE book.genre_id = ?" . $searchClause . "
                ORDER BY book.name";

        return $this->fetchQuery($sql, $params);
    }

    public function latest($limit = 5)
    {
        $sql = "SELECT book.*, author.name AS author_name, Genre.name AS genre_name
                FROM book
                JOIN author ON author.id = book.author_id
                JOIN Genre ON Genre.id = book.genre_id
                ORDER BY book.id DESC
                LIMIT " . (int) $limit;
        return $this->fetchQuery($sql);
    }

    public function countAll()
    {
        $result = $this->fetchQuery("SELECT COUNT(*) AS total FROM book");
        return $result['status'] === 'success' ? (int) $result['data'][0]->total : 0;
    }
}
