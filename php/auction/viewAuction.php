<?php

require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/completeAuctions.php';

completeAuctions($pdo);

// Retrieve auction ID
$auctionId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$auctionId || $auctionId < 1) {
    exit("Invalid auction ID.");
}

// Only retrieve published auctions that have not passed
$sql = "SELECT
            Auction.*,
            Branch.branchName,
            Category.categoryName,
            AuctionType.typeName,
            SessionType.sessionName,
            SessionType.startTime,
            SessionType.endTime
        FROM Auction
        INNER JOIN Branch
            ON Auction.branchId = Branch.branchId
        INNER JOIN Category
            ON Auction.categoryId = Category.categoryId
        INNER JOIN AuctionType
            ON Auction.auctionTypeId = AuctionType.auctionTypeId
        INNER JOIN SessionType
            ON Auction.sessionTypeId = SessionType.sessionTypeId
        WHERE Auction.auctionId = ?
        AND Auction.auctionStatus = 'Published'
        AND Auction.auctionDate >= CURRENT_DATE";

$stmt = $pdo->prepare($sql);
$stmt->execute([$auctionId]);
$auction = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$auction) {
    http_response_code(404);
    exit("Auction is not available.");
}

// Retrieve published lots only. No pricing or reserve values are selected.
$sql = "SELECT
            Lot.lotId,
            Lot.lotNumber,
            Lot.itemId,
            Item.itemTitle,
            Item.artistName,
            Item.itemDescription,
            (
                SELECT imagePath
                FROM ItemImage
                WHERE ItemImage.itemId = Item.itemId
                ORDER BY isPrimary DESC, itemImageId ASC
                LIMIT 1
            ) AS imagePath
        FROM Lot
        INNER JOIN Item
            ON Lot.itemId = Item.itemId
        INNER JOIN Auction
            ON Lot.auctionId = Auction.auctionId
        WHERE Lot.auctionId = ?
        AND Lot.lotStatus = 'Published'
        ORDER BY Lot.lotNumber ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$auctionId]);
$lots = $stmt->fetchAll(PDO::FETCH_ASSOC);
