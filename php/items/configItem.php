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

    $uploadedPaths = [];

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

        // Upload item images
$uploadDirectory = '/var/www/private-item-images/';

if (!empty($_FILES['itemImages']['name'])) {

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $fileInfo = new finfo(FILEINFO_MIME_TYPE);

    if (count($_FILES['itemImages']['name']) > 3) {
        throw new RuntimeException("Maximum of three images allowed.");
    }

    foreach ($_FILES['itemImages']['tmp_name'] as $index => $tmpName) {

        $error = $_FILES['itemImages']['error'][$index];

        if ($error === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException("Image upload failed.");
        }

        // Validate image size (2 MB maximum)
        if ($_FILES['itemImages']['size'][$index] > 5 * 1024 * 1024) {
            throw new RuntimeException("Image is too large.");
        }

        // Validate actual image format
        $mimeType = $fileInfo->file($tmpName);

        if (!isset($allowedTypes[$mimeType]) ||
            getimagesize($tmpName) === false) {
            throw new RuntimeException("Invalid image format.");
        }

        // Generate a unique filename
        $fileName = bin2hex(random_bytes(16))
            . '.' . $allowedTypes[$mimeType];

        $filePath = $uploadDirectory . $fileName;

        // Save the uploaded image
        if (!move_uploaded_file($tmpName, $filePath)) {
            throw new RuntimeException("Unable to save image.");
        }

        $uploadedPaths[] = $filePath;

        // Make the first uploaded image primary
        $isPrimary = count($uploadedPaths) === 1 ? 1 : 0;

        // Save image reference in database
        $sql = "INSERT INTO ItemImage (
                    itemId,
                    imagePath,
                    isPrimary
                ) VALUES (?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $itemId,
            $fileName,
            $isPrimary
        ]);
    }
}

// Commit item, metrics and image records
$pdo->commit();

// Redirect back to the private catalogue
header("Location: /templates/admin/manageItems.html.php?success=1");
exit;

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Remove uploaded images if the transaction fails
    foreach ($uploadedPaths as $filePath) {
        if (is_file($filePath)) {
            unlink($filePath);
        }
    }

    error_log($e->getMessage());
    exit("Unable to create item. Please check the item details and images.");
}
}