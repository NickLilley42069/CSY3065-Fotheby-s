<?php

require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/completeAuctions.php';

completeAuctions($pdo);
// Retrieve the auction ID from the URL
$auctionId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$auctionId || $auctionId < 1) {
    exit("Invalid auction ID.");
}

// Update lot publication status
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'updateLotStatus') {

    $lotId = filter_input(INPUT_POST, 'lotId', FILTER_VALIDATE_INT);
    $lotStatus = $_POST['lotStatus'] ?? '';

    if (!$lotId || $lotId < 1) {
        exit("Invalid lot ID.");
    }

    if (!in_array($lotStatus, ['Draft', 'Published'], true)) {
        exit("Invalid lot status.");
    }

    $sql = "UPDATE Lot
            INNER JOIN Auction ON Lot.auctionId = Auction.auctionId
            SET Lot.lotStatus = ?
            WHERE Lot.lotId = ?
            AND Lot.auctionId = ?
            AND Lot.lotStatus IN ('Draft', 'Published')
            AND Auction.auctionStatus IN ('Pending', 'Published')";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$lotStatus, $lotId, $auctionId]);

    header("Location: ?id=" . $auctionId);
    exit;
}

// Create a CSRF token for the publication form
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['lotPublicationToken'])) {
    $_SESSION['lotPublicationToken'] = bin2hex(random_bytes(32));
}

$lotPublicationToken = $_SESSION['lotPublicationToken'];

// Update a lot's publication status
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'updatePublication') {

    $submittedToken = $_POST['csrfToken'] ?? '';

    if (!is_string($submittedToken)
        || !hash_equals($lotPublicationToken, $submittedToken)) {
        exit("Invalid request. Please refresh the page and try again.");
    }

    $lotId = filter_input(INPUT_POST, 'lotId', FILTER_VALIDATE_INT);
    $lotStatus = $_POST['lotStatus'] ?? '';

    // Validate the submitted lot ID and status
    if (!$lotId || $lotId < 1) {
        
        exit("Invalid lot ID.");
    }

    if (!in_array($lotStatus, ['Draft', 'Published'], true)) {
        
        exit("Invalid lot status.");
    }

    // Only update lots associated with the selected auction
    $sql = "UPDATE Lot
            SET lotStatus = ?
            WHERE lotId = ?
            AND auctionId = ?
            AND lotStatus IN ('Draft', 'Published')";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$lotStatus, $lotId, $auctionId]);

    // Redirect back to the selected auction
    header("Location: /templates/admin/auction.html.php?id=" . $auctionId, true, 303);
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

// Retrieve all lots associated with the auction, including drafts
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
$lots = $stmt->fetchAll(PDO::FETCH_ASSOC);
