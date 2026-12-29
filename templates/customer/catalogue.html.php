<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . "/../../php/auction/viewAuction.php";

startTemplate();
?>



<section class="cataloguePage" catalogueTitle">
    <a class="catalogueBackLink" href="auctions.html.php">Back to Auctions</a>

    <header class="catalogueHeader">
        <h1 id="catalogueTitle"><?= htmlspecialchars($auction['auctionName']) ?></h1>
        <p class="catalogueLocation">Location: <?= htmlspecialchars($auction['branchName']) ?></p>
        <p class="catalogueDescription"><?= htmlspecialchars($auction['auctionDescription']) ?></p>
        <div class="catalogueMeta">
            <p>Category: <?= htmlspecialchars($auction['categoryName']) ?></p>
            <p>Type: <?= htmlspecialchars($auction['typeName']) ?></p>
            <p>Date: <?= htmlspecialchars($auction['auctionDate']) ?></p>
            <p>Session: <?= htmlspecialchars($auction['sessionName']) ?></p>
            <p>Time: <?= htmlspecialchars($auction['startTime']) ?> - <?= htmlspecialchars($auction['endTime']) ?></p>
            <p>Status: <?= htmlspecialchars($auction['auctionStatus']) ?></p>
        </div>
    </header>

    <form class="catalogueFilters" method="GET">
        <input type="hidden" name="id" value="<?= (int)$auctionId ?>">

        <input
            type="search"
            name="search"
            placeholder="Search catalogue"
            value="<?= htmlspecialchars($search) ?>">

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
        <a href="catalogue.html.php?id=<?= (int)$auctionId ?>">Clear Filters</a>
    </form>

    <section class="auctionLots"">
        <?php if (empty($lots)): ?>
            <p class="catalogueEmpty">No matching items found in this catalogue.</p>
        <?php endif; ?>

        <?php foreach ($lots as $lot): ?>
            <article class="lotCard">
                <h2 class="lotNumber">Lot <?= (int)$lot['lotNumber'] ?></h2>
                <?php if (!empty($lot['imagePath'])): ?>
                    <img
                        src="/php/items/viewImage.php?file=<?= rawurlencode($lot['imagePath']) ?>&amp;auctionId=<?= (int)$auctionId ?>"
                        alt="<?= htmlspecialchars($lot['itemTitle']) ?>"
                        class="itemImage">
                <?php endif; ?>

                <div class="lotCardInfo">
                    <h3><?= htmlspecialchars($lot['itemTitle']) ?></h3>
                    <p>Artist: <?= htmlspecialchars($lot['artistName'] ?? 'Unknown Artist') ?></p>
                    <a href="item.html.php?id=<?= (int)$lot['itemId'] ?>&auctionId=<?= (int)$auctionId ?>">
                        View Item
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </section>

    <a class="catalogueBookingLink" href="booking.html.php?id=<?= (int)$auction['auctionId'] ?>">
        Book Attendance
    </a>
</section>

<?php
endTemplate("Catalogue");
?>
