<?php

require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/../functions/id.php';
require_once __DIR__ . '/../functions/images.php';

$fileName = '';

if (isset($_GET['file'])) {
    $fileName = $_GET['file'];
}

validateImageName($fileName);

// Retrieve customer image
if (isset($_GET['auctionId'])) {

    $auctionId = getId('auctionId');
    $image = getCustomerImage($pdo, $fileName, $auctionId);

} else {

    // Check administrator authentication
    session_start();

    if (empty($_SESSION['adminId'])) {
        exit("Access denied.");
    }

    $image = getPrivateImage($pdo, $fileName);
}

// Check image exists
if (!$image) {
    exit("Image not found.");
}

// Display image
displayItemImage($image['imagePath']);