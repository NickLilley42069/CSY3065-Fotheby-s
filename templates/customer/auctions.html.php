<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . "/../../php/auction/customerAuctions.php";

startTemplate();
?>



<section class="auctionPage" auctionPageTitle">
    <h1 id="auctionPageTitle">Auctions</h1>

    <form class="auctionFilters" method="GET">
        <input
            type="search"
            name="search"
            placeholder="Search auctions"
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

        <button type="submit">Search</button>
        <a href="auctions.html.php">Clear Filters</a>
    </form>

    <?php if (empty($auctions)): ?>
        <p class="auctionEmpty">No matching auctions found.</p>
    <?php endif; ?>

    <div class="auctionGrid">
        <?php foreach ($auctions as $auction): ?>
            <article class="auctionCard">
                <div class="auctionCardDetails">
                    <h2><?= htmlspecialchars($auction['auctionName']) ?></h2>
                    <p>Date: <?= htmlspecialchars($auction['auctionDate']) ?></p>
                    <p>Session: <?= htmlspecialchars($auction['sessionName']) ?></p>
                    <p>Time: <?= htmlspecialchars($auction['startTime']) ?>
                        - <?= htmlspecialchars($auction['endTime']) ?></p>
                    <p>Location: <?= htmlspecialchars($auction['branchName']) ?></p>
                    <p>Category: <?= htmlspecialchars($auction['categoryName']) ?></p>
                </div>

                <a class="auctionCardLink" href="catalogue.html.php?id=<?= $auction['auctionId'] ?>">
                    View Auction &amp; Catalogue
                </a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php
endTemplate("Auction");
?>
