<?php
require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/completeAuctions.php';

completeAuctions($pdo);

$sql = "SELECT
            Auction.*,
            Branch.branchName,
            SessionType.sessionName,
            SessionType.startTime,
            SessionType.endTime,
            Category.categoryName,
            AuctionType.typeName
        FROM Auction
        INNER JOIN Branch
            ON Auction.branchId = Branch.branchId
        INNER JOIN SessionType
            ON Auction.sessionTypeId = SessionType.sessionTypeId
        INNER JOIN Category
            ON Auction.categoryId = Category.categoryId
        INNER JOIN AuctionType
            ON Auction.auctionTypeId = AuctionType.auctionTypeId
        ORDER BY Auction.auctionDate ASC";

$stmt = $pdo->query($sql);
$auctions = $stmt->fetchAll(PDO::FETCH_ASSOC);