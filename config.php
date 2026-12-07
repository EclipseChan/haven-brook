<?php
date_default_timezone_set('Asia/Manila');
session_start();

$db = [
    'host' => 'localhost',
    'name' => 'haven_brook',
    'user' => 'root',
    'pass' => '',
];

if (file_exists(__DIR__ . '/config.local.php')) {
    $db = array_merge($db, require __DIR__ . '/config.local.php');
}

try {
    $pdo = new PDO(
        "mysql:host={$db['host']};dbname={$db['name']};charset=utf8mb4",
        $db['user'],
        $db['pass']
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $ex) {
    http_response_code(500);
    exit('Sorry, this site cannot connect to the database right now. Please try again later.');
}


function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8");
}