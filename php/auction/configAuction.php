<?php

require_once __DIR__ . '/../auth/requireAdmin.php';
require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/completeAuctions.php';
require_once __DIR__ . '/../functions/id.php';

completeAuctions($pdo);

// Retrieve categories
$sql = "SELECT categoryId, categoryName FROM Category";
$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll();

// Retrieve auction types
$sql = "SELECT auctionTypeId, typeName FROM AuctionType";
$stmt = $pdo->query($sql);
$auctionTypes = $stmt->fetchAll();

// Retrieve branches
$sql = "SELECT branchId, branchName FROM Branch";
$stmt = $pdo->query($sql);
$branches = $stmt->fetchAll();

// Retrieve sessions
$sql = "SELECT sessionTypeId, sessionName FROM SessionType";
$stmt = $pdo->query($sql);
$sessions = $stmt->fetchAll();

// Default values for a new auction
$auction = [
    'auctionId' => '',
    'auctionName' => '',
    'auctionDescription' => '',
    'categoryId' => '',
    'auctionTypeId' => '',
    'branchId' => '',
    'sessionTypeId' => '',
    'auctionDate' => '',
    'auctionStatus' => 'Pending'
];

// Retrieve an existing auction
if (isset($_GET['id'])) {

    $auctionId = getId('id');

    $sql = "SELECT * FROM Auction WHERE auctionId = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$auctionId]);
    $auction = $stmt->fetch();

    if (!$auction) {
        exit("Auction not found.");
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve submitted auction details
    $auctionId = getPostValue('auctionId');
    $auctionName = trim(getPostValue('auctionName'));
    $auctionDescription = trim(getPostValue('auctionDescription'));
    $categoryId = getPostId('categoryId');
    $auctionTypeId = getPostId('auctionTypeId');
    $branchId = getPostId('branchId');
    $sessionTypeId = getPostId('sessionTypeId');
    $auctionDate = getPostValue('auctionDate');

    // Validate required fields
    if (empty($auctionName) ||
        empty($auctionDescription) ||
        empty($auctionDate)) {

        exit("Please complete all required fields.");
    }

    // Update an existing auction
    if ($auctionId !== '') {

        $auctionId = getPostId('auctionId');
        $auctionStatus = getPostValue('auctionStatus');

        // Retrieve the current auction status
        $sql = "SELECT auctionStatus
                FROM Auction
                WHERE auctionId = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$auctionId]);
        $currentAuction = $stmt->fetch();

        // Check that the auction exists
        if (!$currentAuction) {
            exit("Auction not found.");
        }

        // Prevent completed auctions from being updated
        if ($currentAuction['auctionStatus'] === 'Completed') {
            exit("Completed auctions cannot be updated.");
        }

        // Validate the selected status
        if ($auctionStatus !== 'Pending' &&
            $auctionStatus !== 'Published' &&
            $auctionStatus !== 'Cancelled') {

            exit("Invalid auction status.");
        }

        // Update the auction details
        $sql = "UPDATE Auction SET
                    auctionName = ?,
                    auctionDescription = ?,
                    categoryId = ?,
                    auctionTypeId = ?,
                    branchId = ?,
                    sessionTypeId = ?,
                    auctionDate = ?,
                    auctionStatus = ?
                WHERE auctionId = ?
                AND auctionStatus <> 'Completed'";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $auctionName,
            $auctionDescription,
            $categoryId,
            $auctionTypeId,
            $branchId,
            $sessionTypeId,
            $auctionDate,
            $auctionStatus,
            $auctionId
        ]);

        header("Location: /templates/admin/auctionConfig.html.php?id=$auctionId&updated=1");
        exit;
    }

    // Create a new auction
    else {

        // New auctions are automatically pending
        $auctionStatus = 'Pending';

        $sql = "INSERT INTO Auction (
                    auctionName,
                    auctionDescription,
                    categoryId,
                    auctionTypeId,
                    branchId,
                    sessionTypeId,
                    auctionDate,
                    auctionStatus
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $auctionName,
            $auctionDescription,
            $categoryId,
            $auctionTypeId,
            $branchId,
            $sessionTypeId,
            $auctionDate,
            $auctionStatus
        ]);

        header("Location: /templates/admin/auctionConfig.html.php?success=1");
        exit;
    }
}