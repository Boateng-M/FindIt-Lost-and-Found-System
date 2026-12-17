# FindIt-Lost-and-Found-System
A web-based system for reporting, searching and recovering lost items on USTED-K campus.
<?php

function getDatabase($dbName = 'findit_system') {
    $host = '127.0.0.1';
    $user = 'root';
    $pass = ''; // Default XAMPP/WAMP password is empty

    try {
        $dsn = "mysql:host=$host;dbname=$dbName;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        return $pdo;
    } catch (PDOException $e) {
        die("Database Connection Error: Make sure MySQL is running and 'database.sql' is imported. Details: " . $e->getMessage());
    }
}
