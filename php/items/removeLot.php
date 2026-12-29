<?php

require_once __DIR__ . '/../auth/requireAdmin.php';
require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/../functions/id.php';
require_once __DIR__ . '/../functions/lot.php';

// Validate request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Invalid request.");
}

// Retrieve submitted IDs
$lotId = getPostId('lotId');
$auctionId = getPostId('auctionId');

// Remove lot
removeLot($pdo, $lotId, $auctionId);

// Return to auction
header("Location: /templates/admin/auction.html.php?id=$auctionId");
exit;