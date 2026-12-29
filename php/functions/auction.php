<?php
// Check whether auction can be deleted
function checkAuctionDeletion($pdo, $auctionId) {

    $sql = "SELECT auctionId FROM Auction
            WHERE auctionId = ?
            AND auctionStatus IN ('Pending', 'Cancelled')";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$auctionId]);

    return $stmt->fetch();
}

// Check for associated lots and bookings
function checkAuctionDependencies($pdo, $auctionId) {

    $sql = "SELECT auctionId FROM Lot WHERE auctionId = ?
            UNION
            SELECT auctionId FROM Booking WHERE auctionId = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$auctionId, $auctionId]);

    return $stmt->fetch();
}

// Delete auction
function deleteAuction($pdo, $auctionId) {

    $sql = "DELETE FROM Auction
            WHERE auctionId = ?
            AND auctionStatus IN ('Pending', 'Cancelled')
            AND NOT EXISTS (
                SELECT 1 FROM Lot WHERE Lot.auctionId = Auction.auctionId
            )
            AND NOT EXISTS (
                SELECT 1 FROM Booking WHERE Booking.auctionId = Auction.auctionId
            )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$auctionId]);

    return $stmt->rowCount();
}