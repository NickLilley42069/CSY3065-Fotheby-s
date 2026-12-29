<?php

require_once __DIR__ . '/../auth/requireAdmin.php';
require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/../functions/id.php';
require_once __DIR__ . '/../functions/item.php';
require_once __DIR__ . '/../functions/images.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Invalid request.");
}

$itemId = getPostId('itemId');

if (empty(getPrivateItem($pdo, $itemId))) {
    exit("Item not found.");
}

if (checkItemLots($pdo, $itemId)) {
    exit("Cannot delete an item allocated to an auction.");
}

$images = getItemImages($pdo, $itemId);

deleteItemImages($pdo, $itemId);
deleteItemMetrics($pdo, $itemId);

if (deleteItem($pdo, $itemId) !== 1) {
    exit("Unable to delete item.");
}

deleteImageFiles($images);

header("Location: /templates/admin/manageItems.html.php");
exit;