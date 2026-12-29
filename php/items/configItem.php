<?php

require_once __DIR__ . '/../auth/requireAdmin.php';
require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/../functions/id.php';
require_once __DIR__ . '/../functions/item.php';
require_once __DIR__ . '/../functions/images.php';

// Retrieve categories and clients
$categories = getItemCategories($pdo);
$clients = getItemClients($pdo);

// Handle item creation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve IDs
    $categoryId = getPostId('categoryId');
    $clientId = getPostId('clientId');

    // Retrieve item details
    $itemReference = trim(getPostValue('itemReference'));
    $itemTitle = trim(getPostValue('itemTitle'));
    $artistName = trim(getPostValue('artistName'));
    $itemPeriod = trim(getPostValue('itemPeriod'));
    $itemDescription = trim(getPostValue('itemDescription'));
    $itemCondition = trim(getPostValue('itemCondition'));
    $itemProvenance = trim(getPostValue('itemProvenance'));
    $itemAuthenticity = trim(getPostValue('itemAuthenticity'));

    // Retrieve item measurements
    $itemHeight = getPostValue('itemHeight');
    $itemWidth = getPostValue('itemWidth');
    $itemDepth = getPostValue('itemDepth');
    $itemWeight = getPostValue('itemWeight');

    // Retrieve additional item metrics
    $itemMedium = trim(getPostValue('itemMedium'));
    $itemMaterial = trim(getPostValue('itemMaterial'));
    $itemFrame = trim(getPostValue('itemFrame'));

    // Validate required fields
    if ($itemReference === '' || $itemTitle === '') {
        exit("Please complete all required fields.");
    }

    // Validate measurements
    validateMeasurement($itemHeight);
    validateMeasurement($itemWidth);
    validateMeasurement($itemDepth);
    validateMeasurement($itemWeight);

    // Validate frame option
    if ($itemFrame !== 'Yes' && $itemFrame !== 'No') {
        exit("Please select a valid frame option.");
    }

    // Validate images before creating item
    validateItemImages();

    // Create item
    $itemId = createItem(
        $pdo,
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
    );

    // Save item metrics
    createItemMetrics(
        $pdo,
        $itemId,
        $itemHeight,
        $itemWidth,
        $itemDepth,
        $itemWeight,
        $itemMedium,
        $itemMaterial,
        $itemFrame
    );

    // Upload images
    uploadItemImages($pdo, $itemId);

    // Return to private catalogue
    header("Location: /templates/admin/manageItems.html.php?success=1");
    exit;
}