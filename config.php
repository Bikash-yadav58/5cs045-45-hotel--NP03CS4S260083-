
<?php


if (PHP_SAPI === 'cli-server') {
    // Local development through SSH tunnel
    $host = '127.0.0.1;port=3307';
} else {
    
    $host = 'localhost';
}


$db = 'np03cs4s260083';
$user = 'np03cs4s260083';
$pass = 'peXS4yLCrSoHjh';
$charset = 'utf8mb4';


$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// 4. PDO options
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];

try {

    $pdo = new PDO($dsn, $user, $pass, $options);

    echo "Database connected successfully!";

} catch (PDOException $e) {

    error_log($e->getMessage());

    exit("Database connection failed.");

}

?>
