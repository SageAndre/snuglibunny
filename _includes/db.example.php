<?php
// === DATABASE CONNECTION ===

// 1. Set your database credentials
$db_host = '127.0.0.1';
$db_name = 'your_db_name';
$db_user = 'your_db_user';
$db_pass = 'YOUR_PASSWORD_HERE';

// 2. Set options for PDO (PHP Data Objects)
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch as associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Use real prepared statements
];

// 3. Create the database connection
try {
     $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass, $options);
} catch (\PDOException $e) {
     // If connection fails, stop the script and show an error
     // In a real-world site, you might log this error instead of showing it
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>