<?php
require_once __DIR__ . '/CategoryTree.php';

$pdo = new PDO('mysql:host=db;dbname=test_task2;charset=utf8', 'user', 'password');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$tree = new CategoryTree($pdo);
echo '<pre>';
print_r($tree->getTree());
