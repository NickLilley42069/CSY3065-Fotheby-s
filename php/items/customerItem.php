<?php

require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/../auction/completeAuctions.php';
require_once __DIR__ . '/../functions/id.php';
require_once __DIR__ . '/../functions/item.php';

// Update completed auctions
completeAuctions($pdo);

// Retrieve item and auction IDs
$itemId = getId('id');
$auctionId = getId('auctionId');

// Retrieve published item
$items = getCustomerItem($pdo, $itemId, $auctionId);

// Check whether item is available
if (empty($items)) {
    exit("Item is not available.");
}