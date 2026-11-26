<?php
session_start();

$pdo = new PDO("mysql:host=localhost;dbname=haven_brook;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>