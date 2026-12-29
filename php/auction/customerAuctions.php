<?php

require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/completeAuctions.php';
require_once __DIR__ . '/../functions/id.php';

completeAuctions($pdo);

// Default search and category values
$search = '';
$categoryId = '';

// Retrieve the search value
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Retrieve the selected category
if (!empty($_GET['categoryId'])) {
    $categoryId = getId('categoryId');
}

// Retrieve categories for filtering
$sql = "SELECT categoryId, categoryName FROM Category";
$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll();

// Retrieve published upcoming auctions
$sql = "SELECT
            Auction.*,
            Branch.branchName,
            Category.categoryName,
            AuctionType.typeName,
            SessionType.sessionName,
            SessionType.startTime,
            SessionType.endTime
        FROM Auction
        INNER JOIN Branch
            ON Auction.branchId = Branch.branchId
        INNER JOIN Category
            ON Auction.categoryId = Category.categoryId
        INNER JOIN AuctionType
            ON Auction.auctionTypeId = AuctionType.auctionTypeId
        INNER JOIN SessionType
            ON Auction.sessionTypeId = SessionType.sessionTypeId
        WHERE Auction.auctionStatus = 'Published'
        AND Auction.auctionDate >= CURRENT_DATE";

$params = [];

// Search for matching auctions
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

// Order auctions by date
$sql .= " ORDER BY Auction.auctionDate ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$auctions = $stmt->fetchAll();