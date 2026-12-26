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

// Default values for creating a new auction
$auction = [
    'auctionId' => '',
    'auctionName' => '',
    'auctionDescription' => '',
    'categoryId' => '',
    'auctionTypeId' => '',
    'branchId' => '',
    'sessionTypeId' => '',
    'auctionDate' => '',
    'auctionStatus' => ''
];

// Check whether an existing auction is being edited
if (isset($_GET['id'])) {

    $auctionId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$auctionId || $auctionId < 1) {
        exit("Invalid auction ID.");
    }

    $sql = "SELECT * FROM Auction WHERE auctionId = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$auctionId]);

    $auction = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$auction) {
        exit("Auction not found.");
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $auctionId = $_POST['auctionId'] ?? '';
    $auctionName = trim($_POST['auctionName'] ?? '');
    $auctionDescription = trim($_POST['auctionDescription'] ?? '');
    $categoryId = $_POST['categoryId'] ?? '';
    $auctionTypeId = $_POST['auctionTypeId'] ?? '';
    $branchId = $_POST['branchId'] ?? '';
    $sessionTypeId = $_POST['sessionTypeId'] ?? '';
    $auctionDate = $_POST['auctionDate'] ?? '';
    $auctionStatus = $_POST['auctionStatus'] ?? '';

    // Validate required fields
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

        // Update an existing auction
        if ($auctionId !== '') {

            $auctionId = filter_var($auctionId, FILTER_VALIDATE_INT);

            if (!$auctionId || $auctionId < 1) {
                exit("Invalid auction ID.");
            }

            $sql = "SELECT auctionId FROM Auction WHERE auctionId = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$auctionId]);

            if (!$stmt->fetch()) {
                exit("Auction not found.");
            }

            $sql = "UPDATE Auction SET
                        auctionName = ?,
                        auctionDescription = ?,
                        categoryId = ?,
                        auctionTypeId = ?,
                        branchId = ?,
                        sessionTypeId = ?,
                        auctionDate = ?,
                        auctionStatus = ?
                    WHERE auctionId = ?";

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

    } catch (PDOException $e) {
        error_log($e->getMessage());
        echo "Unable to save auction.";
    }
}