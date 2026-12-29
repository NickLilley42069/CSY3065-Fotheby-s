<?php

require_once __DIR__ . '/../../database/dbConnect.php';

// Retrieve categories
$sql = "SELECT categoryId, categoryName FROM Category";
$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Retrieve clients
$sql = "SELECT clientId, clientFirstName, clientLastName
        FROM Client
        ORDER BY clientLastName, clientFirstName";

$stmt = $pdo->query($sql);
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle item creation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $categoryId = filter_input(INPUT_POST, 'categoryId', FILTER_VALIDATE_INT);
    $clientId = filter_input(INPUT_POST, 'clientId', FILTER_VALIDATE_INT);

    $itemReference = trim($_POST['itemReference'] ?? '');
    $itemTitle = trim($_POST['itemTitle'] ?? '');
    $artistName = trim($_POST['artistName'] ?? '');
    $itemPeriod = trim($_POST['itemPeriod'] ?? '');
    $itemDescription = trim($_POST['itemDescription'] ?? '');
    $itemCondition = trim($_POST['itemCondition'] ?? '');
    $itemProvenance = trim($_POST['itemProvenance'] ?? '');
    $itemAuthenticity = trim($_POST['itemAuthenticity'] ?? '');
    // Retrieve item metrics
    $itemHeight = $_POST['itemHeight'] ?? '';
    $itemWidth = $_POST['itemWidth'] ?? '';
    $itemDepth = $_POST['itemDepth'] ?? '';
    $itemWeight = $_POST['itemWeight'] ?? '';

    $itemMedium = trim($_POST['itemMedium'] ?? '');
    $itemMaterial = trim($_POST['itemMaterial'] ?? '');
    $itemFrame = trim($_POST['itemFrame'] ?? '');

    // Validate numerical measurements
    foreach ([$itemHeight, $itemWidth, $itemDepth, $itemWeight] as $metric) {
        if ($metric !== '' && (
            !is_numeric($metric) ||
            $metric < 0 ||
            $metric > 999999999.999
        )) {
            exit("Invalid item measurement.");
        }
    }
    if (!in_array($itemFrame, ['Yes', 'No'], true)) {
    exit("Please select a valid frame option.");
    }
    // Validate required fields
    if (
        !$categoryId ||
        $categoryId < 1 ||
        !$clientId ||
        $clientId < 1 ||
        empty($itemReference) ||
        empty($itemTitle)
    ) {
        exit("Please complete all required fields.");
    }

    

    try {
        $pdo->beginTransaction();
        // Insert new item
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

                // Retrieve the newly created item ID
        $itemId = $pdo->lastInsertId();

        // Insert item metrics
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
            $itemHeight !== '' ? $itemHeight : null,
            $itemWidth !== '' ? $itemWidth : null,
            $itemDepth !== '' ? $itemDepth : null,
            $itemWeight !== '' ? $itemWeight : null,
            $itemMedium !== '' ? $itemMedium : null,
            $itemMaterial !== '' ? $itemMaterial : null,
            $itemFrame !== '' ? $itemFrame : null
        ]);

        // Commit both inserts
        $pdo->commit();

        header("Location: /templates/admin/manageItems.html.php?success=1");
        exit;

  } catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());
    exit("Unable to create item.");

}
}