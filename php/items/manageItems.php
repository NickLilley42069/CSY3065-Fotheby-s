<?php

require_once __DIR__ . '/../auth/requireAdmin.php';
require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/../functions/id.php';
require_once __DIR__ . '/../functions/item.php';

// Default search and category values
$search = '';
$categoryId = '';

// Retrieve search value
if (isset($_GET['search'])) {

    if (is_string($_GET['search'])) {
        $search = trim($_GET['search']);
    }
}

// Retrieve category filter
if (!empty($_GET['categoryId'])) {
    $categoryId = getId('categoryId');
}

// Retrieve available categories
$categories = getItemCategories($pdo);

// Retrieve matching items
$items = getPrivateItems($pdo, $search, $categoryId);