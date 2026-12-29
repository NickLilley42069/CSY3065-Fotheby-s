<?php

require_once __DIR__ . '/../auth/requireAdmin.php';
require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/completeAuctions.php';
require_once __DIR__ . '/../functions/id.php';

// Automatically complete finished auctions
completeAuctions($pdo);

// Retrieve the auction ID
$auctionId = getId('id');

// Update lot publication status
if (checkAction('updatePublication')) {

    // Retrieve the submitted lot details
    $lotId = getPostId('lotId');
    $lotStatus = getPostValue('lotStatus');

    // Validate the lot status
    if ($lotStatus !== 'Draft' && $lotStatus !== 'Published') {
        exit("Invalid lot status.");
    }

    // Update the lot status
    $sql = "UPDATE Lot
            INNER JOIN Auction
                ON Lot.auctionId = Auction.auctionId
            SET Lot.lotStatus = ?
            WHERE Lot.lotId = ?
            AND Lot.auctionId = ?
            AND Lot.lotStatus IN ('Draft', 'Published')
            AND Auction.auctionStatus IN ('Pending', 'Published')";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$lotStatus, $lotId, $auctionId]);

    // Return to the auction page
    header("Location: auction.html.php?id=" . $auctionId);
    exit;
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
$auction = $stmt->fetch();

// Check that the auction exists
if (!$auction) {
    exit("Auction not found.");
}

// Retrieve the lots associated with the auction
$sql = "SELECT
            Lot.lotId,
            Lot.lotNumber,
            Lot.itemId,
            Lot.lotStatus,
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
$lots = $stmt->fetchAll();