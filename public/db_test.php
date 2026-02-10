<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=el_daleel', 'root', '');
    echo "Connected successfully to 127.0.0.1";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

echo "<br>";

try {
    $pdo = new PDO('mysql:host=localhost;port=3306;dbname=el_daleel', 'root', '');
    echo "Connected successfully to localhost";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
