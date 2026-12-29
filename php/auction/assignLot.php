<?php

require_once __DIR__ . '/../../database/dbConnect.php';

// Retrieve the auction ID from the URL
$auctionId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$auctionId || $auctionId < 1) {
    exit("Invalid auction ID.");
}

// Handle price updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['action'] ?? '') === 'updatePrices') {

    $lotId = filter_input(INPUT_POST, 'lotId', FILTER_VALIDATE_INT);
    $postedAuctionId = filter_input(INPUT_POST, 'auctionId', FILTER_VALIDATE_INT);

    $lowerEstimate = filter_input(INPUT_POST, 'lowerEstimate', FILTER_VALIDATE_FLOAT);
    $upperEstimate = filter_input(INPUT_POST, 'upperEstimate', FILTER_VALIDATE_FLOAT);
    $reservePrice = filter_input(INPUT_POST, 'reservePrice', FILTER_VALIDATE_FLOAT);

    // Validate IDs
    if (!$lotId || $lotId < 1 || $postedAuctionId !== $auctionId) {
        exit("Invalid lot or auction ID.");
    }

    // Validate prices
    foreach ([$lowerEstimate, $upperEstimate, $reservePrice] as $price) {
        if ($price === false || $price === null ||
            !is_finite($price) || $price < 0 ||
            $price > 9999999999999.99) {
            exit("Invalid price.");
        }
    }

    // Ensure the upper estimate is not below the lower estimate
    if ($upperEstimate < $lowerEstimate) {
        exit("Upper estimate cannot be below the lower estimate.");
    }

    // Update lot prices
    $sql = "UPDATE Lot
            SET lowerEstimate = ?,
                upperEstimate = ?,
                reservePrice = ?
            WHERE lotId = ? AND auctionId = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $lowerEstimate,
        $upperEstimate,
        $reservePrice,
        $lotId,
        $auctionId
    ]);

    // Redirect back to the auction page
    header("Location: /templates/admin/auction.html.php?id=$auctionId");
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