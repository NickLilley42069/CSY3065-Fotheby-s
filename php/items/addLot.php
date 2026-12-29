<?php

require_once __DIR__ . '/../auth/requireAdmin.php';
require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/../functions/id.php';
require_once __DIR__ . '/../functions/lot.php';

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Invalid request.");
}

// Retrieve submitted IDs
$auctionId = getPostId('auctionId');
$itemId = getPostId('itemId');

// Verify auction exists
if (!checkAuctionExists($pdo, $auctionId)) {
    exit("Auction not found.");
}

// Verify item exists
if (!checkItemExists($pdo, $itemId)) {
    exit("Item not found.");
}

// Check for duplicate lots
if (checkDuplicateLot($pdo, $auctionId, $itemId)) {

    header("Location: /templates/admin/auction.html.php?id=$auctionId&duplicate=1");
    exit;
}

// Retrieve next lot number
$lotNumber = getNextLotNumber($pdo, $auctionId);

// Create lot
createLot($pdo, $auctionId, $itemId, $lotNumber);

// Return to auction
header("Location: /templates/admin/auction.html.php?id=$auctionId&added=1");
exit;