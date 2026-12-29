<?php

require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/../auction/completeAuctions.php';

completeAuctions($pdo);

// Retrieve the item ID and auction ID from the URL
$itemId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$auctionId = filter_input(INPUT_GET, 'auctionId', FILTER_VALIDATE_INT);

if (!$itemId || $itemId < 1 || !$auctionId || $auctionId < 1) {
    exit("Invalid item or auction ID.");
}

// Only retrieve an item from a published lot in a published, upcoming auction.
// Do not select prices, reserve values or private seller information.
$sql = "SELECT
            Item.itemId,
            Item.itemReference,
            Item.itemTitle,
            Item.artistName,
            Item.itemPeriod,
            Item.itemDescription,
            Item.itemCondition,
            Item.itemProvenance,
            Item.itemAuthenticity,
            Category.categoryName,
            ItemMetrics.itemHeight,
            ItemMetrics.itemWidth,
            ItemMetrics.itemDepth,
            ItemMetrics.itemWeight,
            ItemMetrics.itemMedium,
            ItemMetrics.itemMaterial,
            ItemMetrics.itemFrame,
            Lot.lotNumber,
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
        INNER JOIN Lot
            ON Item.itemId = Lot.itemId
        INNER JOIN Auction
            ON Lot.auctionId = Auction.auctionId
        WHERE Item.itemId = ?
        AND Auction.auctionId = ?
        AND Lot.lotStatus = 'Published'
        AND Auction.auctionStatus = 'Published'
        AND Auction.auctionDate >= CURRENT_DATE
        ORDER BY Lot.lotNumber ASC
        LIMIT 1";

$stmt = $pdo->prepare($sql);
$stmt->execute([$itemId, $auctionId]);

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($items)) {
    
    exit("Item is not available.");
}
