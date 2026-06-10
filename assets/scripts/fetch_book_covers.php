<?php
require_once __DIR__ . '/../../database/Database.php';

const COVER_WIDTH = 220;
const JPEG_QUALITY = 82;

function normalizeText($value)
{
    $value = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) ?: $value;
    $value = strtolower($value);
    return trim(preg_replace('/[^a-z0-9]+/', ' ', $value));
}

function requestJson($url)
{
    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_USERAGENT => 'Bibliophant/1.0 (book cover importer)',
    ]);
    $body = curl_exec($curl);
    $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);

    if ($status !== 200 || $body === false) {
        return null;
    }

    return json_decode($body, true);
}

function findCoverId($title, $author)
{
    $query = http_build_query([
        'title' => $title,
        'author' => $author,
        'fields' => 'title,author_name,cover_i',
        'limit' => 10,
    ]);
    $data = requestJson('https://openlibrary.org/search.json?' . $query);

    if (!$data || empty($data['docs'])) {
        return null;
    }

    $wantedTitle = normalizeText($title);
    $wantedAuthor = normalizeText($author);
    $authorParts = array_values(array_filter(explode(' ', $wantedAuthor)));
    $authorSurname = end($authorParts);
    $best = null;
    $bestScore = 0;

    foreach ($data['docs'] as $candidate) {
        if (empty($candidate['cover_i']) || empty($candidate['title'])) {
            continue;
        }

        $candidateTitle = normalizeText($candidate['title']);
        $score = $candidateTitle === $wantedTitle ? 100 : 0;

        if ($score === 0 && (str_contains($candidateTitle, $wantedTitle) || str_contains($wantedTitle, $candidateTitle))) {
            $score = 55;
        }

        foreach ($candidate['author_name'] ?? [] as $candidateAuthor) {
            $normalizedAuthor = normalizeText($candidateAuthor);
            if ($normalizedAuthor === $wantedAuthor) {
                $score += 50;
                break;
            }
            if ($authorSurname && str_contains($normalizedAuthor, $authorSurname)) {
                $score += 25;
                break;
            }
        }

        if ($score > $bestScore) {
            $bestScore = $score;
            $best = (int) $candidate['cover_i'];
        }
    }

    return $bestScore >= 80 ? $best : null;
}

function downloadCover($coverId)
{
    $url = 'https://covers.openlibrary.org/b/id/' . $coverId . '-M.jpg';
    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_USERAGENT => 'Bibliophant/1.0 (book cover importer)',
    ]);
    $bytes = curl_exec($curl);
    $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    $contentType = curl_getinfo($curl, CURLINFO_CONTENT_TYPE);

    if ($status !== 200 || !$bytes || !str_starts_with((string) $contentType, 'image/')) {
        return null;
    }

    return $bytes;
}

function saveOptimizedJpeg($bytes, $path)
{
    $source = @imagecreatefromstring($bytes);
    if (!$source) {
        return false;
    }

    $sourceWidth = imagesx($source);
    $sourceHeight = imagesy($source);
    if ($sourceWidth < 40 || $sourceHeight < 60) {
        return false;
    }

    $width = min(COVER_WIDTH, $sourceWidth);
    $height = (int) round($sourceHeight * ($width / $sourceWidth));
    $target = imagecreatetruecolor($width, $height);
    $background = imagecolorallocate($target, 255, 255, 255);
    imagefill($target, 0, 0, $background);
    imagecopyresampled($target, $source, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight);

    $saved = imagejpeg($target, $path, JPEG_QUALITY);
    return $saved;
}

$database = new Database();
$result = $database->fetchQuery(
    "SELECT book.id, book.name, author.name AS author_name
     FROM book
     JOIN author ON author.id = book.author_id
     WHERE book.cover_image IS NULL OR TRIM(book.cover_image) = ''
     ORDER BY book.name"
);

if ($result['status'] !== 'success') {
    fwrite(STDERR, $result['data'] . PHP_EOL);
    exit(1);
}

$saved = 0;
$missed = [];

foreach ($result['data'] as $book) {
    echo '[' . $book->id . '] ' . $book->name . ' - ' . $book->author_name . ': ';
    $coverId = findCoverId($book->name, $book->author_name);

    if (!$coverId) {
        echo "no reliable match\n";
        $missed[] = $book->name;
        continue;
    }

    $bytes = downloadCover($coverId);
    $relativePath = 'uploads/cover_openlibrary_' . (int) $book->id . '.jpg';
    $absolutePath = dirname(__DIR__, 2) . '/' . $relativePath;

    if (!$bytes || !saveOptimizedJpeg($bytes, $absolutePath)) {
        echo "download failed\n";
        $missed[] = $book->name;
        continue;
    }

    $update = $database->executeQuery(
        "UPDATE book SET cover_image = ? WHERE id = ? AND (cover_image IS NULL OR TRIM(cover_image) = '')",
        [$relativePath, (int) $book->id]
    );

    if ($update['status'] !== 'success' || $update['affectedRows'] !== 1) {
        @unlink($absolutePath);
        echo "database update failed\n";
        $missed[] = $book->name;
        continue;
    }

    echo "saved\n";
    $saved++;
    usleep(120000);
}

echo PHP_EOL . 'Saved: ' . $saved . PHP_EOL;
echo 'Not found: ' . count($missed) . PHP_EOL;
foreach ($missed as $title) {
    echo '- ' . $title . PHP_EOL;
}
