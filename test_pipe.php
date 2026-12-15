<?php
// Try different socket formats
$formats = [
    'mysql:host=.;unix_socket=\\.\pipe\MySQL;dbname=raadarsh_ppdb_test',
    'mysql:host=.;unix_socket=\\\\.\pipe\MySQL;dbname=raadarsh_ppdb_test',
    'mysql:unix_socket=\\.\pipe\MySQL;dbname=raadarsh_ppdb_test',
    'mysql:unix_socket=\\\\.\pipe\MySQL;dbname=raadarsh_ppdb_test',
    'mysql:host=localhost;unix_socket=\\.\pipe\MySQL;dbname=raadarsh_ppdb_test',
];

foreach ($formats as $dsn) {
    echo "Trying: $dsn\n";
    try {
        $pdo = new PDO($dsn, 'root', '', [PDO::ATTR_TIMEOUT => 5]);
        echo "  Connected!\n";
        $stmt = $pdo->query('SELECT 1');
        var_dump($stmt->fetch());
        break;
    } catch (Exception $e) {
        echo "  Error: " . $e->getMessage() . "\n";
    }
}