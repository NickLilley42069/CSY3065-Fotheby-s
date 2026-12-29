<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . "/../../php/items/viewItems.php";

startTemplate();
?>



<!-- A list of Auctions-->
<!--I want to make it appear as a list so the admin can click on it to view it and it opens in a view page BUT then on that view page, I -->
<h1>Items</h1>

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

                    <a href="itemConfig.html.php?id=<?= $itemId ?>">
                        Edit Item
                    </a>

                    <form action="/php/items/deleteItem.php" method="post">

                        <input type="hidden" name="itemId" value="<?= $itemId ?>">

                        <button type="submit"
                                onclick="return confirm('Delete this item?')">
                            Delete Item
                        </button>

                    </form>

                </div>

                <div class="itemMetrics">

                    <p>
                        Item Height
                        <?= htmlspecialchars($item['itemHeight']) ?>
                    </p>
                    <p>
                        Item Width
                        <?= htmlspecialchars($item['itemWidth']) ?>
                    </p>
                    <p>
                        Item Depth
                        <?= htmlspecialchars($item['itemDepth']) ?>
                    </p>
                    <p>
                        Item Weight
                        <?= htmlspecialchars($item['itemWeight']) ?>
                    </p>
                    <p>
                        Medium
                        <?= htmlspecialchars($item['itemMedium']) ?>
                    </p>
                    <p>
                        Material
                        <?= htmlspecialchars($item['itemMaterial']) ?>
                    </p>
                    <p>
                        Frame
                        <?= htmlspecialchars($item['itemFrame']) ?>
                    </p>

                </div>
            </div>

        <?php endforeach; ?>

</div>

<?php endTemplate("Item"); ?>
