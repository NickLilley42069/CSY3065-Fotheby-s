<?php
require_once __DIR__ . '/../../database/dbConnect.php';

// Retrieve categories
$sql = "SELECT categoryId, categoryName FROM Category";
$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Retrieve auction types
$sql = "SELECT auctionTypeId, typeName FROM AuctionType";
$stmt = $pdo->query($sql);
$auctionTypes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Retrieve branches
$sql = "SELECT branchId, branchName FROM Branch";
$stmt = $pdo->query($sql);
$branches = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Retrieve sessions
$sql = "SELECT sessionTypeId, sessionName FROM SessionType";
$stmt = $pdo->query($sql);
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $auctionName = trim($_POST['auctionName'] ?? '');
    $auctionDescription = trim($_POST['auctionDescription'] ?? '');
    $categoryId = $_POST['categoryId'] ?? '';
    $auctionTypeId = $_POST['auctionTypeId'] ?? '';
    $branchId = $_POST['branchId'] ?? '';
    $sessionTypeId = $_POST['sessionTypeId'] ?? '';
    $auctionDate = $_POST['auctionDate'] ?? '';
    $auctionStatus = $_POST['auctionStatus'] ?? '';

    if (
    empty($auctionName) ||
    empty($auctionDescription) ||
    empty($categoryId) ||
    empty($auctionTypeId) ||
    empty($branchId) ||
    empty($sessionTypeId) ||
    empty($auctionDate) ||
    empty($auctionStatus)
) {
    exit("Please complete all required fields.");
}

    try {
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

    } catch (PDOException $e) {
        error_log($e->getMessage());
        echo "Auction creation failed.";
    }
}