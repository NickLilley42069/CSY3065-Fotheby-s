<?php

// Verify and lock auction
function lockLotAuction($pdo, $auctionId) {

    $sql = "SELECT auctionId
            FROM Auction
            WHERE auctionId = ?
            FOR UPDATE";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$auctionId]);

    return $stmt->fetch();
}

// Check whether item exists
function checkItemExists($pdo, $itemId) {

    $sql = "SELECT itemId
            FROM Item
            WHERE itemId = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$itemId]);

    return $stmt->fetch();
}

// Check whether item is already in the auction
function checkDuplicateLot($pdo, $auctionId, $itemId) {

    $sql = "SELECT lotId
            FROM Lot
            WHERE auctionId = ?
            AND itemId = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$auctionId, $itemId]);

    return $stmt->fetch();
}

// Retrieve next available lot number
function getNextLotNumber($pdo, $auctionId) {

    $sql = "SELECT COALESCE(MAX(lotNumber), 0) + 1 AS nextLotNumber
            FROM Lot
            WHERE auctionId = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$auctionId]);

    $result = $stmt->fetch();

    return $result['nextLotNumber'];
}

// Add item to auction catalogue
function createLot($pdo, $auctionId, $itemId, $lotNumber) {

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
}

// Check whether auction exists
function checkAuctionExists($pdo, $auctionId) {

    $sql = "SELECT auctionId
            FROM Auction
            WHERE auctionId = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$auctionId]);

    return $stmt->fetch();
}

// Remove lot from auction
function removeLot($pdo, $lotId, $auctionId) {

    $sql = "DELETE FROM Lot
            WHERE lotId = ?
            AND auctionId = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$lotId, $auctionId]);
}