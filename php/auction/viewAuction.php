<?php

require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/completeAuctions.php';

completeAuctions($pdo);

// Retrieve auction ID
$auctionId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$auctionId || $auctionId < 1) {
    exit("Invalid auction ID.");
}

$search = trim((string) filter_input(INPUT_GET, 'search'));
$medium = trim((string) filter_input(INPUT_GET, 'medium'));
$material = trim((string) filter_input(INPUT_GET, 'material'));
$categoryId = filter_input(INPUT_GET, 'categoryId', FILTER_VALIDATE_INT);

// Only retrieve published auctions that have not passed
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
$auction = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$auction) {
    http_response_code(404);
    exit("Auction is not available.");
}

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
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
$mediums = $stmt->fetchAll(PDO::FETCH_COLUMN);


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
$materials = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Retrieve published lots only. No pricing or reserve values are selected.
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

if ($search !== '') {

    $sql .= " AND (
                Item.itemTitle LIKE ?
                OR Item.artistName LIKE ?
                OR Item.itemDescription LIKE ?
                OR Lot.lotNumber LIKE ?
              )";

    $searchTerm = '%' . $search . '%';

    array_push(
        $params,
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm
    );
}

if ($categoryId && $categoryId > 0) {
    $sql .= " AND Item.categoryId = ?";
    $params[] = $categoryId;
}

if ($medium !== '') {
    $sql .= " AND ItemMetrics.itemMedium = ?";
    $params[] = $medium;
}

if ($material !== '') {
    $sql .= " AND ItemMetrics.itemMaterial = ?";
    $params[] = $material;
}

$sql .= " ORDER BY Lot.lotNumber ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$lots = $stmt->fetchAll(PDO::FETCH_ASSOC);