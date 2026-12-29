<?php

require_once __DIR__ . '/../../database/dbConnect.php';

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
        ORDER BY Item.itemId DESC";

$stmt = $pdo->query($sql);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);