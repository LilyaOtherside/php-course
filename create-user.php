<?php

if (empty($_POST['name']) || empty($_POST['phone'])) {
    var_dump('Please fill in all fields');
    echo '<a href="http://localhost">Back to form</a>';
    exit;
}

$host = 'my_database'; // for Docker
$user = 'root';
$password = 'secret';
$database = 'nt_04_db';

$dsn = "mysql:host=$host;dbname=$database";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $fields = [
        'name' => trim(htmlspecialchars($_POST['name'])),
        'phone' => trim(htmlspecialchars($_POST['phone'])),
    ];
    $pdo = new PDO($dsn, $user, $password, $options); // PDO

    $sql = 'INSERT INTO customers (name, phone) VALUES (:name, :phone)';
    $query = $pdo->prepare($sql);

    if (!$query->execute($fields)) {
        throw new Exception('Oops! Something went wrong.');
    }

    echo 'Congrats! Your account has been created!';

    $query = $pdo->prepare('SELECT name, phone, rating FROM customers WHERE id = :id');
    $query->bindValue(':id', $pdo->lastInsertId(), PDO::PARAM_INT);
    $query->execute();

    var_dump($query->fetch());
    echo '<br><a href="http://localhost">Back to form</a>';
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
