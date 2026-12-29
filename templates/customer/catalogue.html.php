<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . "/../../php/auction/viewAuction.php";

startTemplate();
?>


<form method="GET">

    <input type="hidden" name="id" value="<?= (int)$auctionId ?>">

    <!-- Search -->
    <input
        type="search"
        name="search"
        placeholder="Search catalogue"
        value="<?= htmlspecialchars($search) ?>">

    <!-- Category Filter -->
    <select name="categoryId">

        <option value="">All Categories</option>

        <?php foreach ($categories as $category): ?>

            <option
                value="<?= (int)$category['categoryId'] ?>"
                <?= $categoryId == $category['categoryId'] ? 'selected' : '' ?>>

                <?= htmlspecialchars($category['categoryName']) ?>

            </option>

        <?php endforeach; ?>

    </select>

    <!-- Medium Filter -->
    <?php if (!empty($mediums)): ?>

        <select name="medium">

            <option value="">All Mediums</option>

            <?php foreach ($mediums as $option): ?>

                <option
                    value="<?= htmlspecialchars($option) ?>"
                    <?= $medium === $option ? 'selected' : '' ?>>

                    <?= htmlspecialchars($option) ?>

                </option>

            <?php endforeach; ?>

        </select>

    <?php endif; ?>

    <!-- Material Filter -->
    <?php if (!empty($materials)): ?>

        <select name="material">

            <option value="">All Materials</option>

            <?php foreach ($materials as $option): ?>

                <option
                    value="<?= htmlspecialchars($option) ?>"
                    <?= $material === $option ? 'selected' : '' ?>>

                    <?= htmlspecialchars($option) ?>

                </option>

            <?php endforeach; ?>

        </select>

    <?php endif; ?>

    <button type="submit">Search</button>

    <a href="catalogue.html.php?id=<?= (int)$auctionId ?>">
        Clear Filters
    </a>

</form>

<h1>Auctions</h1>

<h1><?= htmlspecialchars($auction['auctionName']) ?></h1>

<section class="auctionDetails">

    <p><?= htmlspecialchars($auction['auctionDescription']) ?></p>

    <p>Category: <?= htmlspecialchars($auction['categoryName']) ?></p>

    <p>Type: <?= htmlspecialchars($auction['typeName']) ?></p>

    <p>Location: <?= htmlspecialchars($auction['branchName']) ?></p>

    <p>Date: <?= htmlspecialchars($auction['auctionDate']) ?></p>

    <p>Session: <?= htmlspecialchars($auction['sessionName']) ?></p>

    <p>Time: <?= htmlspecialchars($auction['startTime']) ?>
        - <?= htmlspecialchars($auction['endTime']) ?></p>

    <p>Status: <?= htmlspecialchars($auction['auctionStatus']) ?></p>

    <a href="auctions.html.php">Back to Auctions</a>

</section>

<section class="auctionLots">

    <h2>Auction Catalogue</h2>

    <?php if (empty($lots)): ?>
        <p>No matching items found in this catalogue.</p>
    <?php endif; ?>

    <?php foreach ($lots as $lot): ?>

        <div class="lotCard">

            <h3>Lot <?= (int)$lot['lotNumber'] ?></h3>

            <?php if (!empty($lot['imagePath'])): ?>

                <img
                    src="/php/items/viewImage.php?file=<?= rawurlencode($lot['imagePath']) ?>&amp;auctionId=<?= (int)$auctionId ?>"
                    alt="<?= htmlspecialchars($lot['itemTitle']) ?>"
                    class="itemImage">

            <?php endif; ?>

            <h4><?= htmlspecialchars($lot['itemTitle']) ?></h4>

            <p>
                Artist: <?= htmlspecialchars($lot['artistName'] ?? 'Unknown Artist') ?>
            </p>

            <a href="item.html.php?id=<?= (int)$lot['itemId'] ?>&auctionId=<?= (int)$auctionId ?>">
                View Item
            </a>

        </div>

    <?php endforeach; ?>

</section>

<a href="booking.html.php?id=<?= (int)$auction['auctionId'] ?>">
    Book Attendance
</a>

<?php
endTemplate("Catalogue");
?>