<?php

require_once __DIR__ . '/../auth/requireAdmin.php';
require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/completeAuctions.php';
require_once __DIR__ . '/../functions/id.php';

completeAuctions($pdo);

// Default filter values
$search = '';
$categoryId = '';
$status = '';

// Retrieve search value
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Retrieve selected category
if (!empty($_GET['categoryId'])) {
    $categoryId = getId('categoryId');
}

// Retrieve selected status
if (isset($_GET['status'])) {
    $status = trim($_GET['status']);
}

// Retrieve categories for filtering
$sql = "SELECT categoryId, categoryName FROM Category";
$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll();

// Available auction statuses
$statuses = ['Pending', 'Published', 'Completed', 'Cancelled'];

// Retrieve auctions
$sql = "SELECT
            Auction.*,
            Branch.branchName,
            SessionType.sessionName,
            SessionType.startTime,
            SessionType.endTime,
            Category.categoryName,
            AuctionType.typeName
        FROM Auction
        INNER JOIN Branch
            ON Auction.branchId = Branch.branchId
        INNER JOIN SessionType
            ON Auction.sessionTypeId = SessionType.sessionTypeId
        INNER JOIN Category
            ON Auction.categoryId = Category.categoryId
        INNER JOIN AuctionType
            ON Auction.auctionTypeId = AuctionType.auctionTypeId
        WHERE 1 = 1";

$params = [];

// Search auctions
if ($search !== '') {

    $sql .= " AND (
                Auction.auctionName LIKE ?
                OR Auction.auctionDescription LIKE ?
                OR Branch.branchName LIKE ?
              )";

    $searchTerm = '%' . $search . '%';

    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

// Filter by category
if ($categoryId !== '') {

    $sql .= " AND Auction.categoryId = ?";
    $params[] = $categoryId;
}

// Filter by status
if ($status === 'Pending' ||
    $status === 'Published' ||
    $status === 'Completed' ||
    $status === 'Cancelled') {

    $sql .= " AND Auction.auctionStatus = ?";
    $params[] = $status;
}

// Order auctions by date
$sql .= " ORDER BY Auction.auctionDate ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$auctions = $stmt->fetchAll();