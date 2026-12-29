<?php

require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/completeAuctions.php';
require_once __DIR__ . '/../functions/id.php';

completeAuctions($pdo);

// Retrieve auction ID
$auctionId = getId('id');

// Default filter values
$search = '';
$medium = '';
$material = '';
$categoryId = '';

// Retrieve search value
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Retrieve selected medium
if (isset($_GET['medium'])) {
    $medium = trim($_GET['medium']);
}

// Retrieve selected material
if (isset($_GET['material'])) {
    $material = trim($_GET['material']);
}

// Retrieve selected category
if (!empty($_GET['categoryId'])) {
    $categoryId = getId('categoryId');
}

// Retrieve published upcoming auction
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
        WHERE Auction.auctionId = ?
        AND Auction.auctionStatus = 'Published'
        AND Auction.auctionDate >= CURRENT_DATE";

$stmt = $pdo->prepare($sql);
$stmt->execute([$auctionId]);
$auction = $stmt->fetch();

// Check that the auction is available
if (!$auction) {
    exit("Auction is not available.");
}

// Retrieve categories
$sql = "SELECT DISTINCT Category.categoryId, Category.categoryName
        FROM Category
        INNER JOIN Item
            ON Category.categoryId = Item.categoryId
        INNER JOIN Lot
            ON Item.itemId = Lot.itemId
        WHERE Lot.auctionId = ?
        AND Lot.lotStatus = 'Published'
        ORDER BY Category.categoryName ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$auctionId]);
$categories = $stmt->fetchAll();

// Retrieve mediums
$sql = "SELECT DISTINCT ItemMetrics.itemMedium
        FROM ItemMetrics
        INNER JOIN Lot
            ON ItemMetrics.itemId = Lot.itemId
        WHERE Lot.auctionId = ?
        AND Lot.lotStatus = 'Published'
        AND ItemMetrics.itemMedium IS NOT NULL
        AND ItemMetrics.itemMedium <> ''
        ORDER BY ItemMetrics.itemMedium ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$auctionId]);
$mediumResults = $stmt->fetchAll();

$mediums = [];

foreach ($mediumResults as $row) {
    $mediums[] = $row['itemMedium'];
}

// Retrieve materials
$sql = "SELECT DISTINCT ItemMetrics.itemMaterial
        FROM ItemMetrics
        INNER JOIN Lot
            ON ItemMetrics.itemId = Lot.itemId
        WHERE Lot.auctionId = ?
        AND Lot.lotStatus = 'Published'
        AND ItemMetrics.itemMaterial IS NOT NULL
        AND ItemMetrics.itemMaterial <> ''
        ORDER BY ItemMetrics.itemMaterial ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$auctionId]);
$materialResults = $stmt->fetchAll();

$materials = [];

foreach ($materialResults as $row) {
    $materials[] = $row['itemMaterial'];
}

// Retrieve published lots
$sql = "SELECT
            Lot.lotId,
            Lot.lotNumber,
            Lot.itemId,
            Item.itemTitle,
            Item.artistName,
            Item.itemDescription,
            (
                SELECT imagePath
                FROM ItemImage
                WHERE ItemImage.itemId = Item.itemId
                ORDER BY isPrimary DESC, itemImageId ASC
                LIMIT 1
            ) AS imagePath
        FROM Lot
        INNER JOIN Item
            ON Lot.itemId = Item.itemId
        INNER JOIN Auction
            ON Lot.auctionId = Auction.auctionId
        LEFT JOIN ItemMetrics
            ON Item.itemId = ItemMetrics.itemId
        WHERE Lot.auctionId = ?
        AND Lot.lotStatus = 'Published'
        AND Auction.auctionStatus = 'Published'
        AND Auction.auctionDate >= CURRENT_DATE";

$params = [$auctionId];

// Search lots
if ($search !== '') {

    $sql .= " AND (
                Item.itemTitle LIKE ?
                OR Item.artistName LIKE ?
                OR Item.itemDescription LIKE ?
                OR Lot.lotNumber LIKE ?
              )";

    $searchTerm = '%' . $search . '%';

    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

// Filter by category
if ($categoryId !== '') {

    $sql .= " AND Item.categoryId = ?";
    $params[] = $categoryId;
}

// Filter by medium
if ($medium !== '') {

    $sql .= " AND ItemMetrics.itemMedium = ?";
    $params[] = $medium;
}

// Filter by material
if ($material !== '') {

    $sql .= " AND ItemMetrics.itemMaterial = ?";
    $params[] = $material;
}

// Order lots by lot number
$sql .= " ORDER BY Lot.lotNumber ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$lots = $stmt->fetchAll();