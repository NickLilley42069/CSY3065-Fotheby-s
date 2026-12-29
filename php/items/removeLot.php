<?php

require_once __DIR__ . '/../../database/dbConnect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Invalid request.");
}

$lotId = filter_input(INPUT_POST, 'lotId', FILTER_VALIDATE_INT);
$auctionId = filter_input(INPUT_POST, 'auctionId', FILTER_VALIDATE_INT);

if (!$lotId || $lotId < 1 || !$auctionId || $auctionId < 1) {
    exit("Invalid lot or auction ID.");
}

$sql = "DELETE FROM Lot
        WHERE lotId = ? AND auctionId = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$lotId, $auctionId]);

header("Location: /templates/admin/auction.html.php?id=$auctionId");
exit;