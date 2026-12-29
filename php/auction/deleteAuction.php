<?php

require_once __DIR__ . '/../auth/requireAdmin.php';
require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/../functions/id.php';
require_once __DIR__ . '/../functions/auction.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Invalid request.");
}

$auctionId = getPostId('auctionId');

if (!checkAuctionDeletion($pdo, $auctionId)) {
    exit("Only pending or cancelled auctions can be deleted.");
}

if (checkAuctionDependencies($pdo, $auctionId)) {
    exit("Cannot delete an auction with lots or bookings.");
}

if (deleteAuction($pdo, $auctionId) !== 1) {
    exit("Unable to delete auction.");
}

header("Location: /templates/admin/manageAuctions.html.php");
exit;