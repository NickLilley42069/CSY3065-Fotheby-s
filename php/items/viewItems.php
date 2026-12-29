<?php

require_once __DIR__ . '/../../database/dbConnect.php';

$itemId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$itemId || $itemId < 1) {
    exit("Invalid item ID.");
}

$sql = "SELECT
            Item.*,
            Category.categoryName,
            ItemMetrics.*,
            (
                SELECT imagePath
                FROM ItemImage
                WHERE ItemImage.itemId = Item.itemId
                ORDER BY isPrimary DESC, itemImageId ASC
                LIMIT 1
            ) AS imagePath
        FROM Item
        INNER JOIN Category
            ON Item.categoryId = Category.categoryId
        LEFT JOIN ItemMetrics
            ON Item.itemId = ItemMetrics.itemId
        WHERE Item.itemId = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$itemId]);

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($items)) {
    exit("Item not found.");
}