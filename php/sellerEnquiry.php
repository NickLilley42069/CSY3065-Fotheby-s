<?php

require_once __DIR__ . '/../database/dbConnect.php';

// Retrieve all item categories from the database
$sql = "SELECT categoryId, categoryName
        FROM Category
        ORDER BY categoryName ASC";

$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);