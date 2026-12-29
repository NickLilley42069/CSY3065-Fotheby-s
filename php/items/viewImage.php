<?php

require_once __DIR__ . '/../../database/dbConnect.php';

$fileName = $_GET['file'] ?? '';

if (!is_string($fileName) ||
    !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $fileName)) {

    http_response_code(404);
    exit;
}

// Check customer visibility
if (isset($_GET['auctionId'])) {

    $auctionId = filter_input(
        INPUT_GET,
        'auctionId',
        FILTER_VALIDATE_INT
    );

    if (!$auctionId || $auctionId < 1) {
        http_response_code(404);
        exit;
    }

    $sql = "SELECT ItemImage.imagePath
            FROM ItemImage
            INNER JOIN Lot
                ON ItemImage.itemId = Lot.itemId
            INNER JOIN Auction
                ON Lot.auctionId = Auction.auctionId
            INNER JOIN SessionType
                ON Auction.sessionTypeId = SessionType.sessionTypeId
            WHERE ItemImage.imagePath = ?
            AND Auction.auctionId = ?
            AND Lot.lotStatus = 'Published'
            AND Auction.auctionStatus = 'Published'
            AND TIMESTAMP(
                Auction.auctionDate,
                SessionType.endTime
            ) > NOW()";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$fileName, $auctionId]);

} else {

    // Only authenticated administrators can view private images
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['adminId'])) {
        http_response_code(403);
        exit;
    }

    $sql = "SELECT imagePath
            FROM ItemImage
            WHERE imagePath = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$fileName]);
}

$imagePath = $stmt->fetchColumn();

if (!$imagePath) {
    http_response_code(404);
    exit;
}

$filePath = '/var/www/private-item-images/' . $imagePath;

if (!is_file($filePath)) {
    http_response_code(404);
    exit;
}

// Display image
$fileInfo = new finfo(FILEINFO_MIME_TYPE);

header('Content-Type: ' . $fileInfo->file($filePath));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');

readfile($filePath);
exit;