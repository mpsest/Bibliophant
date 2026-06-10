# Bibliophant

## Project theme

**Bibliophant** is a web application for managing books and a personal library. It allows users to organize a catalogue by authors and genres, as well as track books they have read or want to read.

## Technologies used

- PHP
- MySQL
- HTML
- CSS
- Bootstrap
- JavaScript

## Main features

- User authentication.
- Management of books, authors, and genres.
- Book search by title, author, genre, or year.
- Upload and display of book covers.
- Personal lists for books already read and books to read.
- Book ratings from 1 to 5 stars.
- Personal comments on books.
- Dashboard with statistics and recently added books.
- User management available to administrators.

## How to run the project

### Requirements

- PHP with the PDO MySQL extension enabled.
- MySQL.
- A local server such as XAMPP or MAMP, or PHP's built-in server.

### Steps

1. Place the project folder inside the local server directory, such as `htdocs` when using XAMPP or MAMP.

2. Start the Apache and MySQL services.

3. Create a database named:

```sql
php_paulaEsteves
```

4. Import the `database/php_paulaEsteves.sql` file into the database using phpMyAdmin or the command line:

```bash
mysql -u root -p php_paulaEsteves < database/php_paulaEsteves.sql
```

5. Open `database/Database.php` and configure the MySQL connection details:

```php
private $servername = "127.0.0.1";
private $username = "root";
private $password = "your_password";
private $dbname = "php_paulaEsteves";
```

6. Open the project in a web browser using the address that corresponds to the project folder:

```text
http://localhost/php_paulaEsteves/pages/login.php
```

You can also start PHP's built-in server from the project root:

```bash
php -S localhost:8000
```

Then open:

```text
http://localhost:8000/pages/login.php
```

### Login credentials

```text
Email: admin@books.test
Password: admin123
```
