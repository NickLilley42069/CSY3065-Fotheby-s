<?php

// Retrieve categories
function getItemCategories($pdo) {

    $sql = "SELECT categoryId, categoryName FROM Category";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
}

// Retrieve clients
function getItemClients($pdo) {

    $sql = "SELECT clientId, clientFirstName, clientLastName
            FROM Client
            ORDER BY clientLastName, clientFirstName";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
}

// Validate item measurement
function validateMeasurement($metric) {

    if ($metric !== '') {

        if (!is_numeric($metric) ||
            $metric < 0 ||
            $metric > 999999999.999) {

            exit("Invalid item measurement.");
        }
    }
}

// Convert empty optional values to null
function optionalValue($value) {

    if ($value === '') {
        return null;
    }

    return $value;
}

// Create item
function createItem($pdo, $categoryId, $clientId,
    $itemReference, $itemTitle, $artistName, $itemPeriod,
    $itemDescription, $itemCondition, $itemProvenance,
    $itemAuthenticity) {

    $sql = "INSERT INTO Item (
                categoryId,
                clientId,
                itemReference,
                itemTitle,
                artistName,
                itemPeriod,
                itemDescription,
                itemCondition,
                itemProvenance,
                itemAuthenticity
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $categoryId,
        $clientId,
        $itemReference,
        $itemTitle,
        $artistName,
        $itemPeriod,
        $itemDescription,
        $itemCondition,
        $itemProvenance,
        $itemAuthenticity
    ]);

    return $pdo->lastInsertId();
}

// Save item metrics
function createItemMetrics($pdo, $itemId, $itemHeight,
    $itemWidth, $itemDepth, $itemWeight, $itemMedium,
    $itemMaterial, $itemFrame) {

    $sql = "INSERT INTO ItemMetrics (
                itemId,
                itemHeight,
                itemWidth,
                itemDepth,
                itemWeight,
                itemMedium,
                itemMaterial,
                itemFrame
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $itemId,
        optionalValue($itemHeight),
        optionalValue($itemWidth),
        optionalValue($itemDepth),
        optionalValue($itemWeight),
        optionalValue($itemMedium),
        optionalValue($itemMaterial),
        optionalValue($itemFrame)
    ]);
}

// Retrieve published customer item
function getCustomerItem($pdo, $itemId, $auctionId) {

    $sql = "SELECT
                Item.itemId,
                Item.itemReference,
                Item.itemTitle,
                Item.artistName,
                Item.itemPeriod,
                Item.itemDescription,
                Item.itemCondition,
                Item.itemProvenance,
                Item.itemAuthenticity,
                Category.categoryName,
                ItemMetrics.itemHeight,
                ItemMetrics.itemWidth,
                ItemMetrics.itemDepth,
                ItemMetrics.itemWeight,
                ItemMetrics.itemMedium,
                ItemMetrics.itemMaterial,
                ItemMetrics.itemFrame,
                Lot.lotNumber,
                (
                    SELECT imagePath
                    FROM ItemImage
                    WHERE ItemImage.itemId = Item.itemId
                    ORDER BY isPrimary DESC, itemImageId ASC
                    LIMIT 1
                ) AS imagePath
            FROM Item
            INNER JOIN Category
                ON Item.categoryId = Category.categoryId
            LEFT JOIN ItemMetrics
                ON Item.itemId = ItemMetrics.itemId
            INNER JOIN Lot
                ON Item.itemId = Lot.itemId
            INNER JOIN Auction
                ON Lot.auctionId = Auction.auctionId
            WHERE Item.itemId = ?
            AND Auction.auctionId = ?
            AND Lot.lotStatus = 'Published'
            AND Auction.auctionStatus = 'Published'
            AND Auction.auctionDate >= CURRENT_DATE
            ORDER BY Lot.lotNumber ASC
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$itemId, $auctionId]);

    return $stmt->fetchAll();
}

// Retrieve and search private catalogue items
function getPrivateItems($pdo, $search, $categoryId) {

    $sql = "SELECT
                Item.itemId,
                Item.itemReference,
                Item.itemTitle,
                Item.artistName,
                Category.categoryName,
                (
                    SELECT imagePath
                    FROM ItemImage
                    WHERE ItemImage.itemId = Item.itemId
                    AND isPrimary = 1
                    ORDER BY itemImageId
                    LIMIT 1
                ) AS imagePath
            FROM Item
            INNER JOIN Category
                ON Item.categoryId = Category.categoryId
            WHERE 1 = 1";

    $params = [];

    // Search for matching items
    if ($search !== '') {

        $sql .= " AND (
                    Item.itemTitle LIKE ?
                    OR Item.artistName LIKE ?
                    OR Item.itemReference LIKE ?
                    OR Category.categoryName LIKE ?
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

    // Order results
    $sql .= " ORDER BY Item.itemId DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}
// Retrieve individual private item
function getPrivateItem($pdo, $itemId) {

    $sql = "SELECT Item.*, Category.categoryName, ItemMetrics.*,
            (
                SELECT imagePath
                FROM ItemImage
                WHERE ItemImage.itemId = Item.itemId
                ORDER BY isPrimary DESC, itemImageId ASC
                LIMIT 1
            ) AS imagePath
            FROM Item
            INNER JOIN Category ON Item.categoryId = Category.categoryId
            LEFT JOIN ItemMetrics ON Item.itemId = ItemMetrics.itemId
            WHERE Item.itemId = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$itemId]);

    return $stmt->fetchAll();
}

// Check whether item is allocated to an auction
function checkItemLots($pdo, $itemId) {

    $sql = "SELECT lotId FROM Lot WHERE itemId = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$itemId]);

    return $stmt->fetch();
}

// Delete item measurements
function deleteItemMetrics($pdo, $itemId) {

    $sql = "DELETE FROM ItemMetrics WHERE itemId = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$itemId]);
}

// Delete item
function deleteItem($pdo, $itemId) {

    $sql = "DELETE FROM Item WHERE itemId = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$itemId]);

    return $stmt->rowCount();
}

// Update existing item details
function updateItem($pdo, $itemId, $categoryId, $clientId,
    $itemReference, $itemTitle, $artistName, $itemPeriod,
    $itemDescription, $itemCondition, $itemProvenance,
    $itemAuthenticity) {

    $sql = "UPDATE Item SET
                categoryId = ?,
                clientId = ?,
                itemReference = ?,
                itemTitle = ?,
                artistName = ?,
                itemPeriod = ?,
                itemDescription = ?,
                itemCondition = ?,
                itemProvenance = ?,
                itemAuthenticity = ?
            WHERE itemId = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $categoryId,
        $clientId,
        $itemReference,
        $itemTitle,
        $artistName,
        $itemPeriod,
        $itemDescription,
        $itemCondition,
        $itemProvenance,
        $itemAuthenticity,
        $itemId
    ]);
}

// Update existing item measurements
function updateItemMetrics($pdo, $itemId, $itemHeight,
    $itemWidth, $itemDepth, $itemWeight, $itemMedium,
    $itemMaterial, $itemFrame) {

    $sql = "UPDATE ItemMetrics SET
                itemHeight = ?,
                itemWidth = ?,
                itemDepth = ?,
                itemWeight = ?,
                itemMedium = ?,
                itemMaterial = ?,
                itemFrame = ?
            WHERE itemId = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        optionalValue($itemHeight),
        optionalValue($itemWidth),
        optionalValue($itemDepth),
        optionalValue($itemWeight),
        optionalValue($itemMedium),
        optionalValue($itemMaterial),
        optionalValue($itemFrame),
        $itemId
    ]);
}