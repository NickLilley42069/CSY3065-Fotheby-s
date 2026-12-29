<?php

require_once __DIR__ . '/../../database/dbConnect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Invalid request.");
}

$auctionId = filter_input(INPUT_POST, 'auctionId', FILTER_VALIDATE_INT);
$itemId = filter_input(INPUT_POST, 'itemId', FILTER_VALIDATE_INT);

// Validate IDs
if (!$auctionId || $auctionId < 1 || !$itemId || $itemId < 1) {
    exit("Invalid auction or item ID.");
}

// Update lot publication status
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'updatePublication') {

    $lotId = filter_input(INPUT_POST, 'lotId', FILTER_VALIDATE_INT);
    $lotStatus = $_POST['lotStatus'] ?? '';

    if (!$lotId || $lotId < 1) {
        exit("Invalid lot ID.");
    }

    if (!in_array($lotStatus, ['Draft', 'Published'], true)) {
        exit("Invalid lot status.");
    }

    $sql = "UPDATE Lot
            SET lotStatus = ?
            WHERE lotId = ?
            AND auctionId = ?
            AND lotStatus IN ('Draft', 'Published')";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$lotStatus, $lotId, $auctionId]);

    header("Location: ?id=" . $auctionId);
    exit;
}

try {

    $pdo->beginTransaction();

    // Verify and lock the auction
    $sql = "SELECT auctionId FROM Auction
            WHERE auctionId = ? FOR UPDATE";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$auctionId]);

    if (!$stmt->fetch()) {
        $pdo->rollBack();
        exit("Auction not found.");
    }

    // Verify the item exists
    $sql = "SELECT itemId FROM Item WHERE itemId = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$itemId]);

    if (!$stmt->fetch()) {
        $pdo->rollBack();
        exit("Item not found.");
    }

    // Check whether item is already in this auction
    $sql = "SELECT lotId FROM Lot
            WHERE auctionId = ? AND itemId = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$auctionId, $itemId]);

    if ($stmt->fetch()) {
        $pdo->rollBack();

        header("Location: /templates/admin/auction.html.php?id=$auctionId&duplicate=1");
        exit;
    }

    // Generate next lot number
    $sql = "SELECT COALESCE(MAX(lotNumber), 0) + 1
            FROM Lot
            WHERE auctionId = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$auctionId]);

    $lotNumber = $stmt->fetchColumn();

    // Add item to auction catalogue
    $sql = "INSERT INTO Lot (
                auctionId,
                itemId,
                lotNumber,
                lowerEstimate,
                upperEstimate,
                reservePrice,
                lotStatus
            ) VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $auctionId,
        $itemId,
        $lotNumber,
        0,
        0,
        0,
        'Draft'
    ]);

    $pdo->commit();

    // Redirect back to auction
    header("Location: /templates/admin/auction.html.php?id=$auctionId&added=1");
    exit;

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());
    exit("Unable to add item to catalogue.");

}