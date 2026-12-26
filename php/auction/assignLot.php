<?php
require_once __DIR__ . '/../../database/dbConnect.php';

// Retrieve the auction ID from the URL
$auctionId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$auctionId || $auctionId < 1) {
    exit("Invalid auction ID.");
}

// Retrieve auction details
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
        WHERE Auction.auctionId = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$auctionId]);
$auction = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$auction) {
    exit("Auction not found.");
}

// Retrieve lots associated with the auction
$sql = "SELECT
            Lot.*,
            Item.itemTitle,
            Item.artistName,
            Item.itemReference
        FROM Lot
        INNER JOIN Item
            ON Lot.itemId = Item.itemId
        WHERE Lot.auctionId = ?
        ORDER BY Lot.lotNumber ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$auctionId]);
$lots = $stmt->fetchAll(PDO::FETCH_ASSOC);