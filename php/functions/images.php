<?php
function saveItemImage($pdo, $itemId, $fileName, $isPrimary) {

    $sql = "INSERT INTO ItemImage (itemId, imagePath, isPrimary)
            VALUES (?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$itemId, $fileName, $isPrimary]);
}

function validateItemImages() {

    if (empty($_FILES['itemImages']['name'])) {
        return;
    }

    if (count($_FILES['itemImages']['name']) > 3) {
        exit("Maximum of three images allowed.");
    }

    foreach ($_FILES['itemImages']['tmp_name'] as $index => $tmpName) {

        $error = $_FILES['itemImages']['error'][$index];

        if ($error === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        if ($error !== UPLOAD_ERR_OK) {
            exit("Image upload failed.");
        }

        if ($_FILES['itemImages']['size'][$index] > 5242880) {
            exit("Image is too large.");
        }

        $image = getimagesize($tmpName);

        if (!$image) {
            exit("Invalid image.");
        }

        if ($image['mime'] !== 'image/jpeg' &&
            $image['mime'] !== 'image/png' &&
            $image['mime'] !== 'image/webp') {

            exit("Invalid image format.");
        }
    }
}

function validateImageName($fileName) {

    if (!is_string($fileName) ||
        !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $fileName)) {

        http_response_code(404);
        exit;
    }
}

// Upload item images
function uploadItemImages($pdo, $itemId) {

    $directory = '/var/www/private-item-images/';
    $isPrimary = 1;

    if (empty($_FILES['itemImages']['name'])) {
        return;
    }

    foreach ($_FILES['itemImages']['tmp_name'] as $index => $tmpName) {

        if ($_FILES['itemImages']['error'][$index] === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        $image = getimagesize($tmpName);

        if (!$image) {
            exit("Invalid image.");
        }

        if ($image['mime'] === 'image/jpeg') {
            $extension = 'jpg';
        } elseif ($image['mime'] === 'image/png') {
            $extension = 'png';
        } elseif ($image['mime'] === 'image/webp') {
            $extension = 'webp';
        } else {
            exit("Invalid image format.");
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $extension;

        if (!move_uploaded_file($tmpName, $directory . $fileName)) {
            exit("Unable to save image.");
        }

        saveItemImage($pdo, $itemId, $fileName, $isPrimary);

        $isPrimary = 0;
    }
}

// Retrieve customer image
function getCustomerImage($pdo, $fileName, $auctionId) {

    $sql = "SELECT ItemImage.imagePath
            FROM ItemImage
            INNER JOIN Lot ON ItemImage.itemId = Lot.itemId
            INNER JOIN Auction ON Lot.auctionId = Auction.auctionId
            INNER JOIN SessionType ON Auction.sessionTypeId = SessionType.sessionTypeId
            WHERE ItemImage.imagePath = ?
            AND Auction.auctionId = ?
            AND Lot.lotStatus = 'Published'
            AND Auction.auctionStatus = 'Published'
            AND TIMESTAMP(Auction.auctionDate, SessionType.endTime) > NOW()";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$fileName, $auctionId]);

    return $stmt->fetch();
}

// Retrieve private image
function getPrivateImage($pdo, $fileName) {

    $sql = "SELECT imagePath FROM ItemImage WHERE imagePath = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$fileName]);

    return $stmt->fetch();
}

// Display image
function displayItemImage($imagePath) {

    validateImageName($imagePath);

    $filePath = '/var/www/private-item-images/' . $imagePath;

    if (!is_file($filePath)) {
        http_response_code(404);
        exit;
    }

    $image = getimagesize($filePath);

    if (!$image) {
        http_response_code(404);
        exit;
    }

    if ($image['mime'] !== 'image/jpeg' &&
        $image['mime'] !== 'image/png' &&
        $image['mime'] !== 'image/webp') {

        http_response_code(404);
        exit;
    }

    header('Content-Type: ' . $image['mime']);
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, no-store');

    readfile($filePath);
    exit;
}
// Retrieve associated images
function getItemImages($pdo, $itemId) {

    $sql = "SELECT imagePath FROM ItemImage WHERE itemId = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$itemId]);

    return $stmt->fetchAll();
}

// Delete image records
function deleteItemImages($pdo, $itemId) {

    $sql = "DELETE FROM ItemImage WHERE itemId = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$itemId]);
}

// Delete stored image files
function deleteImageFiles($images) {

    foreach ($images as $image) {

        validateImageName($image['imagePath']);

        $filePath = '/var/www/private-item-images/' . $image['imagePath'];

        if (is_file($filePath)) {
            if (!unlink($filePath)) {
                exit("Unable to delete image file.");
            }
        }
    }
}