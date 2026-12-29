<?php

require_once __DIR__ . '/../../database/dbConnect.php';

$search = trim((string) filter_input(INPUT_GET, 'search'));

$categoryId = filter_input(
    INPUT_GET,
    'categoryId',
    FILTER_VALIDATE_INT
);

// Retrieve available categories
$sql = "SELECT categoryId, categoryName FROM Category";
$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT
            Item.itemId,
            Item.itemReference,
            Item.itemTitle,
            Item.artistName,
            Category.categoryName,
            (
                SELECT imagePath
                FROM ItemImage
                WHERE ItemImage.itemId = Item.itemId
                AND isPrimary = 1
                ORDER BY itemImageId
                LIMIT 1
            ) AS imagePath
        FROM Item
        INNER JOIN Category
            ON Item.categoryId = Category.categoryId
        WHERE 1 = 1";

$params = [];

// Search for matching items
if ($search !== '') {

    $sql .= " AND (
                Item.itemTitle LIKE ?
                OR Item.artistName LIKE ?
                OR Item.itemReference LIKE ?
                OR Category.categoryName LIKE ?
              )";

    $searchTerm = '%' . $search . '%';

    $params = [
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm
    ];
}

// Filter by category
if ($categoryId && $categoryId > 0) {

    $sql .= " AND Item.categoryId = ?";
    $params[] = $categoryId;
}

// Order results
$sql .= " ORDER BY Item.itemId DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);