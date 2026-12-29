<?php
require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/completeAuctions.php';

completeAuctions($pdo);

$search = trim((string) filter_input(INPUT_GET, 'search'));
$categoryId = filter_input(INPUT_GET, 'categoryId', FILTER_VALIDATE_INT);

// Retrieve categories for filtering
$sql = "SELECT categoryId, categoryName FROM Category";
$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

if ($search !== '') {
    $sql .= " AND (
                Auction.auctionName LIKE ?
                OR Auction.auctionDescription LIKE ?
                OR Branch.branchName LIKE ?
              )";

    $searchTerm = '%' . $search . '%';

    array_push($params, $searchTerm, $searchTerm, $searchTerm);
}

if ($categoryId && $categoryId > 0) {
    $sql .= " AND Auction.categoryId = ?";
    $params[] = $categoryId;
}

$sql .= " ORDER BY Auction.auctionDate ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$auctions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query($sql);
$auctions = $stmt->fetchAll(PDO::FETCH_ASSOC);