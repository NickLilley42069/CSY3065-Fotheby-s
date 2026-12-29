<?php

require_once __DIR__ . '/../auth/requireAdmin.php';
require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/../functions/id.php';
require_once __DIR__ . '/../functions/item.php';

$itemId = getId('id');

$items = getPrivateItem($pdo, $itemId);

if (empty($items)) {
    exit("Item not found.");
}