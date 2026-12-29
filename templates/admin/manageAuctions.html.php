<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . "/../../php/auction/manageAuction.php";

startTemplate();
?>

<!-- A list of Auctions-->
<!--I want to make it appear as a list so the admin can click on it to view it and it opens in a view page BUT then on that view page, I -->
<h1>Auctions</h1>
<!--Button to create a new Auction -->
<section>
    <a href="auctionConfig.html.php" class="createAuctionBtn">Create a New Auction</a>
</section>

<form method="GET">

    <!-- Search -->
    <input
        type="search"
        name="search"
        placeholder="Search auctions"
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

    <!-- Status Filter -->
    <select name="status">

        <option value="">All Statuses</option>

        <?php foreach ($statuses as $option): ?>

            <option
                value="<?= htmlspecialchars($option) ?>"
                <?= $status === $option ? 'selected' : '' ?>>

                <?= htmlspecialchars($option) ?>

            </option>

        <?php endforeach; ?>

    </select>

    <button type="submit">Search</button>

    <a href="manageAuctions.html.php">Clear Filters</a>

</form>

<?php if (empty($auctions)): ?>
    <p>No matching auctions found.</p>
<?php endif; ?>

<section class="auctionGrid">

    <?php foreach ($auctions as $auction): ?>

        <a class="auctionCard"
           href="auction.html.php?id=<?= $auction['auctionId'] ?>">

            <div>
                <h2><?= htmlspecialchars($auction['auctionName']) ?></h2>

                <p>Date: <?= htmlspecialchars($auction['auctionDate']) ?></p>

                <p>Session: <?= htmlspecialchars($auction['sessionName']) ?></p>

                <p>Time: <?= htmlspecialchars($auction['startTime']) ?>
                    - <?= htmlspecialchars($auction['endTime']) ?></p>

                <p>Location: <?= htmlspecialchars($auction['branchName']) ?></p>

                <p>Category: <?= htmlspecialchars($auction['categoryName']) ?></p>

                <p>Status: <?= htmlspecialchars($auction['auctionStatus']) ?></p>
            </div>

        </a>

    <?php endforeach; ?>

</section>

<?php
endTemplate("Auction Management");
?>
