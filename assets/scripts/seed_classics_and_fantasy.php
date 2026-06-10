<?php
require_once __DIR__ . '/../../database/Database.php';

$database = new Database();

$authors = [
    'William Shakespeare' => 'United Kingdom',
    'Alexandre Dumas' => 'France',
    'Miguel de Cervantes' => 'Spain',
    'Homer' => 'Greece',
    'Ursula K. Le Guin' => 'United States',
    'Robin Hobb' => 'United States',
    'Andrzej Sapkowski' => 'Poland',
    'Naomi Novik' => 'United States',
    'V. E. Schwab' => 'United States',
    'Brandon Sanderson' => 'United States',
    'George RR Martin' => 'United States',
    'Holly Black' => 'United States',
    'J. R. R. Tolkien' => 'United Kingdom',
    'Jane Austen' => 'United Kingdom',
    'Charles Dickens' => 'United Kingdom',
    'Leigh Bardugo' => 'United States',
    'Rebecca Yarros' => 'United States',
    'Rick Riordan' => 'United States',
];

$genres = ['Classic', 'Fantasy'];

$books = [
    // William Shakespeare
    ['Hamlet', 342, 1603, 'William Shakespeare', 'Classic'],
    ['Macbeth', 249, 1606, 'William Shakespeare', 'Classic'],
    ['Romeo and Juliet', 336, 1597, 'William Shakespeare', 'Classic'],
    ['Othello', 314, 1604, 'William Shakespeare', 'Classic'],
    ['King Lear', 384, 1606, 'William Shakespeare', 'Classic'],
    ['A Midsummer Night\'s Dream', 256, 1600, 'William Shakespeare', 'Classic'],
    ['The Tempest', 224, 1611, 'William Shakespeare', 'Classic'],
    ['Much Ado About Nothing', 288, 1600, 'William Shakespeare', 'Classic'],
    ['Twelfth Night', 272, 1602, 'William Shakespeare', 'Classic'],
    ['Julius Caesar', 256, 1599, 'William Shakespeare', 'Classic'],

    // More classics
    ['Emma', 474, 1815, 'Jane Austen', 'Classic'],
    ['Mansfield Park', 496, 1814, 'Jane Austen', 'Classic'],
    ['Northanger Abbey', 288, 1817, 'Jane Austen', 'Classic'],
    ['Persuasion', 272, 1817, 'Jane Austen', 'Classic'],
    ['A Tale of Two Cities', 489, 1859, 'Charles Dickens', 'Classic'],
    ['David Copperfield', 882, 1850, 'Charles Dickens', 'Classic'],
    ['Bleak House', 1017, 1853, 'Charles Dickens', 'Classic'],
    ['A Christmas Carol', 104, 1843, 'Charles Dickens', 'Classic'],
    ['The Count of Monte Cristo', 1276, 1844, 'Alexandre Dumas', 'Classic'],
    ['The Three Musketeers', 700, 1844, 'Alexandre Dumas', 'Classic'],
    ['Don Quixote', 992, 1605, 'Miguel de Cervantes', 'Classic'],
    ['The Odyssey', 541, -700, 'Homer', 'Classic'],
    ['The Iliad', 683, -750, 'Homer', 'Classic'],

    // Rebecca Yarros and established fantasy series
    ['Onyx Storm', 544, 2025, 'Rebecca Yarros', 'Fantasy'],
    ['The Two Towers', 352, 1954, 'J. R. R. Tolkien', 'Fantasy'],
    ['The Return of the King', 416, 1955, 'J. R. R. Tolkien', 'Fantasy'],
    ['The Silmarillion', 365, 1977, 'J. R. R. Tolkien', 'Fantasy'],
    ['The Well of Ascension', 590, 2007, 'Brandon Sanderson', 'Fantasy'],
    ['The Hero of Ages', 572, 2008, 'Brandon Sanderson', 'Fantasy'],
    ['Words of Radiance', 1087, 2014, 'Brandon Sanderson', 'Fantasy'],
    ['Oathbringer', 1248, 2017, 'Brandon Sanderson', 'Fantasy'],
    ['Rhythm of War', 1232, 2020, 'Brandon Sanderson', 'Fantasy'],
    ['A Storm of Swords', 973, 2000, 'George RR Martin', 'Fantasy'],
    ['A Feast for Crows', 753, 2005, 'George RR Martin', 'Fantasy'],
    ['A Dance with Dragons', 1056, 2011, 'George RR Martin', 'Fantasy'],
    ['The Wicked King', 336, 2019, 'Holly Black', 'Fantasy'],
    ['The Queen of Nothing', 308, 2019, 'Holly Black', 'Fantasy'],
    ['Siege and Storm', 435, 2013, 'Leigh Bardugo', 'Fantasy'],
    ['Ruin and Rising', 417, 2014, 'Leigh Bardugo', 'Fantasy'],
    ['Crooked Kingdom', 536, 2016, 'Leigh Bardugo', 'Fantasy'],
    ['The Titan\'s Curse', 312, 2007, 'Rick Riordan', 'Fantasy'],
    ['The Battle of the Labyrinth', 361, 2008, 'Rick Riordan', 'Fantasy'],
    ['The Last Olympian', 381, 2009, 'Rick Riordan', 'Fantasy'],

    // Additional fantasy authors
    ['A Wizard of Earthsea', 205, 1968, 'Ursula K. Le Guin', 'Fantasy'],
    ['The Tombs of Atuan', 180, 1971, 'Ursula K. Le Guin', 'Fantasy'],
    ['The Farthest Shore', 223, 1972, 'Ursula K. Le Guin', 'Fantasy'],
    ['Assassin\'s Apprentice', 435, 1995, 'Robin Hobb', 'Fantasy'],
    ['Royal Assassin', 648, 1996, 'Robin Hobb', 'Fantasy'],
    ['Assassin\'s Quest', 757, 1997, 'Robin Hobb', 'Fantasy'],
    ['The Last Wish', 288, 1993, 'Andrzej Sapkowski', 'Fantasy'],
    ['Sword of Destiny', 384, 1992, 'Andrzej Sapkowski', 'Fantasy'],
    ['Blood of Elves', 320, 1994, 'Andrzej Sapkowski', 'Fantasy'],
    ['Uprooted', 438, 2015, 'Naomi Novik', 'Fantasy'],
    ['Spinning Silver', 466, 2018, 'Naomi Novik', 'Fantasy'],
    ['A Darker Shade of Magic', 400, 2015, 'V. E. Schwab', 'Fantasy'],
    ['A Gathering of Shadows', 512, 2016, 'V. E. Schwab', 'Fantasy'],
    ['A Conjuring of Light', 624, 2017, 'V. E. Schwab', 'Fantasy'],
];

function findId(Database $database, $table, $name)
{
    $result = $database->fetchQuery(
        "SELECT id FROM {$table} WHERE name = ? LIMIT 1",
        [$name]
    );

    if ($result['status'] !== 'success') {
        throw new RuntimeException($result['data']);
    }

    return $result['data'][0]->id ?? null;
}

$authorIds = [];
$genreIds = [];
$authorsAdded = 0;
$genresAdded = 0;
$booksAdded = 0;
$booksSkipped = 0;

foreach ($authors as $name => $country) {
    $id = findId($database, 'author', $name);
    if (!$id) {
        $result = $database->executeQuery(
            'INSERT INTO author (name, country) VALUES (?, ?)',
            [$name, $country]
        );
        if ($result['status'] !== 'success') {
            throw new RuntimeException($result['data']);
        }
        $id = (int) $result['lastID'];
        $authorsAdded++;
    }
    $authorIds[$name] = (int) $id;
}

foreach ($genres as $name) {
    $id = findId($database, 'Genre', $name);
    if (!$id) {
        $result = $database->executeQuery('INSERT INTO Genre (name) VALUES (?)', [$name]);
        if ($result['status'] !== 'success') {
            throw new RuntimeException($result['data']);
        }
        $id = (int) $result['lastID'];
        $genresAdded++;
    }
    $genreIds[$name] = (int) $id;
}

foreach ($books as [$name, $pages, $year, $author, $genre]) {
    $existing = $database->fetchQuery(
        'SELECT id FROM book WHERE name = ? AND author_id = ? LIMIT 1',
        [$name, $authorIds[$author]]
    );
    if ($existing['status'] !== 'success') {
        throw new RuntimeException($existing['data']);
    }

    if ($existing['data']) {
        $booksSkipped++;
        continue;
    }

    $result = $database->executeQuery(
        'INSERT INTO book (name, numberOfPages, year, cover_image, author_id, genre_id)
         VALUES (?, ?, ?, NULL, ?, ?)',
        [$name, $pages, $year, $authorIds[$author], $genreIds[$genre]]
    );
    if ($result['status'] !== 'success') {
        throw new RuntimeException($result['data']);
    }
    $booksAdded++;
}

echo "Authors added: {$authorsAdded}\n";
echo "Genres added: {$genresAdded}\n";
echo "Books added: {$booksAdded}\n";
echo "Books already present: {$booksSkipped}\n";
