<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . '/../../php/items/manageItems.php';

$auctionId = filter_input(
    INPUT_GET,
    'auctionId',
    FILTER_VALIDATE_INT
);

startTemplate();
?>



<form method="GET">

    <?php if (!empty($auctionId)): ?>
        <input type="hidden" name="auctionId"
               value="<?= (int)$auctionId ?>">
    <?php endif; ?>

    <input type="search"
           name="search"
           placeholder="Search items..."
           value="<?= htmlspecialchars($search) ?>">

    <select name="categoryId">

        <option value="">All Categories</option>

        <?php foreach ($categories as $category): ?>

            <option value="<?= (int)$category['categoryId'] ?>"
                <?= $categoryId == $category['categoryId']
                    ? 'selected' : '' ?>>

                <?= htmlspecialchars($category['categoryName']) ?>

            </option>

        <?php endforeach; ?>

    </select>

    <button type="submit">Search</button>

</form>

<h1>Item Catalogue</h1>
<?php if (isset($_GET['success'])): ?>
    <p>Item created successfully.</p>
<?php endif; ?>

<a href="itemConfig.html.php" class="createItemButton">
    Create New Item
</a>

<?php if (empty($items)): ?>

    <p>No items have been registered.</p>

<?php else: ?>

    <div class="itemCatalogue">

        <?php foreach ($items as $item): ?>

            <div class="itemCard">

                <?php if (!empty($item['imagePath'])): ?>

                    <img
                        src="/php/items/viewImage.php?file=<?= rawurlencode($item['imagePath']) ?>"
                        alt="<?= htmlspecialchars($item['itemTitle']) ?>"
                        class="itemImage">

                <?php else: ?>

                    <div class="itemPlaceholder">
                        No Image Available
                    </div>

                <?php endif; ?>

                <div class="itemDetails">

                    <p>
                        <?= htmlspecialchars($item['itemReference']) ?>
                    </p>

                    <h2>
                        <?= htmlspecialchars($item['itemTitle']) ?>
                    </h2>

                    <p>
                        <?= htmlspecialchars($item['artistName'] ?? 'Unknown Artist') ?>
                    </p>

                    <p>
                        <?= htmlspecialchars($item['categoryName']) ?>
                    </p>

                    <a href="item.html.php?id=<?= (int)$item['itemId'] ?>">
                        View Item
                    </a>

                    <a href="itemConfig.html.php?id=<?= (int)$item['itemId'] ?>">
                        Edit Item
                    </a>

                    <?php if ($auctionId && $auctionId > 0): ?>

                        <form method="POST" action="/php/items/addLot.php">

                            <input type="hidden" name="auctionId"
                                value="<?= (int)$auctionId ?>">

                            <input type="hidden" name="itemId"
                                value="<?= (int)$item['itemId'] ?>">

                            <button type="submit">Add to Catalogue</button>

                        </form>

                    <?php endif; ?>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

<?php endif; ?>

<?php endTemplate('Item Catalogue'); ?>
