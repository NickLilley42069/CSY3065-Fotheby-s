<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . "/../../php/auction/assignLot.php";

startTemplate();
?>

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

    <a href="manageItems.html.php?auctionId=<?= (int)$auctionId ?>">
        Add Items
    </a>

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

            <form method="POST" action="auction.html.php?id=<?= (int)$auctionId ?>">

                <input type="hidden" name="action" value="updatePrices">

                <input type="hidden" name="lotId"
                    value="<?= (int)$lot['lotId'] ?>">

                <input type="hidden" name="auctionId"
                    value="<?= (int)$auctionId ?>">

                <p>
                    <label>Lower Estimate (£)</label>
                    <input type="number" name="lowerEstimate"
                        min="0" step="0.01" required
                        value="<?= htmlspecialchars($lot['lowerEstimate']) ?>">
                </p>

                <p>
                    <label>Upper Estimate (£)</label>
                    <input type="number" name="upperEstimate"
                        min="0" step="0.01" required
                        value="<?= htmlspecialchars($lot['upperEstimate']) ?>">
                </p>

                <p>
                    <label>Reserve Price (£)</label>
                    <input type="number" name="reservePrice"
                        min="0" step="0.01" required
                        value="<?= htmlspecialchars($lot['reservePrice']) ?>">
                </p>

                <button type="submit">Save Prices</button>

            </form>

            <p>Status: <?= htmlspecialchars($lot['lotStatus']) ?></p>

            <a href="item.html.php?id=<?= $lot['itemId'] ?>">
                View Item
            </a>
        <form method="POST" action="/php/items/removeLot.php"
            onsubmit="return confirm('Remove this item from the catalogue?');">

            <input type="hidden" name="lotId"
                value="<?= (int)$lot['lotId'] ?>">

            <input type="hidden" name="auctionId"
                value="<?= (int)$auctionId ?>">

            <button type="submit">Remove from Catalogue</button>

        </form>
        </div>

    <?php endforeach; ?>
    <a href="auctionBookings.html.php?id=<?= $auction['auctionId'] ?>">
        View Bookings
    </a>
</section>

<?php
endTemplate("Auction");
?>