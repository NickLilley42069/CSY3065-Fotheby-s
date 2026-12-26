<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . "/../../php/auction/assignLot.php";

startTemplate();
?>
<nav>
    <p>Dashboard</p>
    <a href="adminIndex.html.php">Dashboard</a>
    <p>Overall Auction/Item page</p>
    <a href="manageAuctions.html.php">Auctions</a>
    <a href="manageItems.html.php">Items</a>
    <p>Individual Auction/Item page</p>
    <a href="auction.html.php">Auction</a>
    <a href="item.html.php">Item</a>
    <p>manage Auction/Item page</p>
    <a href="auctionConfig.html.php">Auction Config</a>
    <a href="itemConfig.html.php">Item Config</a>

    <p>login</p>
    <a href="../login.html.php">login</a>
</nav>
<!-- A list of Auctions-->
<!--I want to make it appear as a list so the admin can click on it to view it and it opens in a view page BUT then on that view page, I -->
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

    <a href="auctionConfig.html.php?id=<?= $auction['auctionId'] ?>">
        Edit Auction
    </a>

    <a href="manageAuctions.html.php">Back to Auctions</a>

</section>

<section class="auctionLots">

    <h2>Auction Lots</h2>

    <?php if (empty($lots)): ?>
        <p>No lots have been assigned to this auction.</p>
    <?php endif; ?>

    <?php foreach ($lots as $lot): ?>

        <div class="lotCard">

            <h3>Lot <?= htmlspecialchars($lot['lotNumber']) ?></h3>

            <p><?= htmlspecialchars($lot['itemTitle']) ?></p>

            <p>Artist: <?= htmlspecialchars($lot['artistName'] ?? '') ?></p>

            <p>Lower Estimate: £<?= htmlspecialchars($lot['lowerEstimate']) ?></p>

            <p>Upper Estimate: £<?= htmlspecialchars($lot['upperEstimate']) ?></p>

            <p>Reserve Price: £<?= htmlspecialchars($lot['reservePrice'] ?? '') ?></p>

            <p>Status: <?= htmlspecialchars($lot['lotStatus']) ?></p>

            <a href="item.html.php?id=<?= $lot['itemId'] ?>">
                View Item
            </a>

        </div>

    <?php endforeach; ?>
    <a href="auctionBookings.html.php?id=<?= $auction['auctionId'] ?>">
        View Bookings
    </a>
</section>

<?php
endTemplate("Auction");
?>