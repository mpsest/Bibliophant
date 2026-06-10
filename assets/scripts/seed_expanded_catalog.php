<?php
require_once __DIR__ . '/../../database/Database.php';

$database = new Database();

$authors = [
    'J. K. Rowling' => 'United Kingdom',
    'Sarah J Maas' => 'United States',
    'Eiichiro Oda' => 'Japan',
    'Masashi Kishimoto' => 'Japan',
    'Tite Kubo' => 'Japan',
    'Koyoharu Gotouge' => 'Japan',
    'Gege Akutami' => 'Japan',
    'Kohei Horikoshi' => 'Japan',
    'Hajime Isayama' => 'Japan',
    'Tsugumi Ohba' => 'Japan',
    'Hiromu Arakawa' => 'Japan',
    'Naoko Takeuchi' => 'Japan',
    'Akira Toriyama' => 'Japan',
    'Tatsuya Endo' => 'Japan',
    'Tatsuki Fujimoto' => 'Japan',
    'Kentaro Miura' => 'Japan',
    'Natsuki Takaya' => 'Japan',
    'Alan Moore' => 'United Kingdom',
    'Frank Miller' => 'United States',
    'Neil Gaiman' => 'United Kingdom',
    'Art Spiegelman' => 'United States',
    'Marjane Satrapi' => 'Iran',
    'Brian K. Vaughan' => 'United States',
    'G. Willow Wilson' => 'United States',
    'Chip Zdarsky' => 'Canada',
    'Matt Fraction' => 'United States',
];

$genres = ['Fantasy', 'Manga', 'Comics'];

$books = [
    // Harry Potter
    ['Harry Potter and the Prisoner of Azkaban', 317, 1999, 'J. K. Rowling', 'Fantasy'],
    ['Harry Potter and the Goblet of Fire', 636, 2000, 'J. K. Rowling', 'Fantasy'],
    ['Harry Potter and the Order of the Phoenix', 766, 2003, 'J. K. Rowling', 'Fantasy'],
    ['Harry Potter and the Half-Blood Prince', 607, 2005, 'J. K. Rowling', 'Fantasy'],
    ['Harry Potter and the Deathly Hallows', 607, 2007, 'J. K. Rowling', 'Fantasy'],

    // Sarah J. Maas
    ['Crown of Midnight', 418, 2013, 'Sarah J Maas', 'Fantasy'],
    ["The Assassin's Blade", 435, 2014, 'Sarah J Maas', 'Fantasy'],
    ['Heir of Fire', 562, 2014, 'Sarah J Maas', 'Fantasy'],
    ['Queen of Shadows', 648, 2015, 'Sarah J Maas', 'Fantasy'],
    ['Empire of Storms', 693, 2016, 'Sarah J Maas', 'Fantasy'],
    ['Tower of Dawn', 664, 2017, 'Sarah J Maas', 'Fantasy'],
    ['Kingdom of Ash', 984, 2018, 'Sarah J Maas', 'Fantasy'],
    ['Catwoman: Soulstealer', 384, 2018, 'Sarah J Maas', 'Fantasy'],
    ['House of Earth and Blood', 803, 2020, 'Sarah J Maas', 'Fantasy'],
    ['House of Sky and Breath', 805, 2022, 'Sarah J Maas', 'Fantasy'],
    ['House of Flame and Shadow', 848, 2024, 'Sarah J Maas', 'Fantasy'],

    // Manga starter catalog
    ['One Piece, Vol. 1: Romance Dawn', 216, 1997, 'Eiichiro Oda', 'Manga'],
    ['Naruto, Vol. 1: Uzumaki Naruto', 192, 1999, 'Masashi Kishimoto', 'Manga'],
    ['Bleach, Vol. 1: Strawberry and the Soul Reapers', 192, 2002, 'Tite Kubo', 'Manga'],
    ['Demon Slayer, Vol. 1: Cruelty', 192, 2016, 'Koyoharu Gotouge', 'Manga'],
    ['Jujutsu Kaisen, Vol. 1: Ryomen Sukuna', 192, 2018, 'Gege Akutami', 'Manga'],
    ['My Hero Academia, Vol. 1: Izuku Midoriya: Origin', 192, 2014, 'Kohei Horikoshi', 'Manga'],
    ['Attack on Titan, Vol. 1', 208, 2010, 'Hajime Isayama', 'Manga'],
    ['Death Note, Vol. 1: Boredom', 200, 2004, 'Tsugumi Ohba', 'Manga'],
    ['Fullmetal Alchemist, Vol. 1', 192, 2002, 'Hiromu Arakawa', 'Manga'],
    ['Sailor Moon, Vol. 1', 240, 1992, 'Naoko Takeuchi', 'Manga'],
    ['Dragon Ball, Vol. 1: The Monkey King', 192, 1985, 'Akira Toriyama', 'Manga'],
    ['Spy x Family, Vol. 1', 220, 2019, 'Tatsuya Endo', 'Manga'],
    ['Chainsaw Man, Vol. 1: Dog and Chainsaw', 192, 2019, 'Tatsuki Fujimoto', 'Manga'],
    ['Berserk, Vol. 1', 224, 1990, 'Kentaro Miura', 'Manga'],
    ['Fruits Basket, Vol. 1', 216, 1999, 'Natsuki Takaya', 'Manga'],

    // Comics and graphic novels
    ['Watchmen', 416, 1987, 'Alan Moore', 'Comics'],
    ['V for Vendetta', 296, 1988, 'Alan Moore', 'Comics'],
    ['Batman: The Killing Joke', 64, 1988, 'Alan Moore', 'Comics'],
    ['Batman: Year One', 144, 1987, 'Frank Miller', 'Comics'],
    ['Batman: The Dark Knight Returns', 224, 1986, 'Frank Miller', 'Comics'],
    ['The Sandman, Vol. 1: Preludes & Nocturnes', 240, 1989, 'Neil Gaiman', 'Comics'],
    ['Maus', 296, 1991, 'Art Spiegelman', 'Comics'],
    ['Persepolis', 352, 2000, 'Marjane Satrapi', 'Comics'],
    ['Saga, Vol. 1', 160, 2012, 'Brian K. Vaughan', 'Comics'],
    ['Ms. Marvel, Vol. 1: No Normal', 120, 2014, 'G. Willow Wilson', 'Comics'],
    ['Spider-Man: Life Story', 240, 2019, 'Chip Zdarsky', 'Comics'],
    ['Hawkeye, Vol. 1: My Life as a Weapon', 136, 2013, 'Matt Fraction', 'Comics'],
];

function fetchId(Database $database, $table, $name)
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
    $id = fetchId($database, 'author', $name);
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
    $id = fetchId($database, 'Genre', $name);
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

// Correct the existing ACOTAR title without creating a duplicate record.
$database->executeQuery(
    "UPDATE book
     SET name = 'A Court of Mist and Fury'
     WHERE name = 'Court of Mist and Fury' AND author_id = ?",
    [$authorIds['Sarah J Maas']]
);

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
