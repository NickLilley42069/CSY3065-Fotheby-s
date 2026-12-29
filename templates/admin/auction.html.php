<?php

require_once __DIR__ . '/includes/templateHelper.php';
require_once __DIR__ . '/../../php/auction/assignLot.php';

startTemplate();
?>

<h1><?= htmlspecialchars($auction['auctionName']) ?></h1>

<section class="auctionDetails">

    <p><?= htmlspecialchars($auction['auctionDescription'] ?? '') ?></p>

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

    <a href="auctionConfig.html.php?id=<?= (int)$auctionId ?>">
        Edit Auction
    </a>

    <a href="manageAuctions.html.php">Back to Auctions</a>

       <?php if ($auction['auctionStatus'] === 'Pending' ||
          $auction['auctionStatus'] === 'Cancelled'): ?>

            <form action="/php/auction/deleteAuction.php" method="post">

                <input type="hidden" name="auctionId"
                    value="<?= $auctionId ?>">

                <button type="submit"
                        onclick="return confirm('Are you sure you want to delete this auction?')">
                    Delete Auction
                </button>

            </form>

        <?php endif; ?>

</section>

<section class="auctionLots">

    <h2>Auction Lots</h2>

    <?php if (empty($lots)): ?>
        <p>No lots have been assigned to this auction.</p>
    <?php endif; ?>

    <?php foreach ($lots as $lot): ?>

        <div class="lotCard">

            <h3>Lot <?= (int)$lot['lotNumber'] ?></h3>

            <p><?= htmlspecialchars($lot['itemTitle']) ?></p>

            <p>Artist: <?= htmlspecialchars($lot['artistName'] ?? 'Unknown') ?></p>

            <p>Status: <?= htmlspecialchars($lot['lotStatus']) ?></p>

            <?php if (
                in_array($auction['auctionStatus'], ['Pending', 'Published'], true)
                && in_array($lot['lotStatus'], ['Draft', 'Published'], true)
            ): ?>

                <form method="POST" action="?id=<?= (int)$auctionId ?>">

                    <input type="hidden" name="action"
                        value="updatePublication">

                    <input type="hidden" name="lotId"
                        value="<?= (int)$lot['lotId'] ?>">

                    <input type="hidden" name="lotStatus"
                        value="<?= $lot['lotStatus'] === 'Published'
                            ? 'Draft' : 'Published' ?>">

                    <button id="submitBtn" type="submit">
                        <?= $lot['lotStatus'] === 'Published'
                            ? 'Unpublish Lot' : 'Publish Lot' ?>
                    </button>

                </form>

            <?php endif; ?>

                </form>

            <a href="item.html.php?id=<?= (int)$lot['itemId'] ?>">
                View Item
            </a>

            <form method="POST"
                  action="/php/items/removeLot.php"
                  onsubmit="return confirm('Remove this item from the catalogue?');">

                <input type="hidden" name="lotId"
                       value="<?= (int)$lot['lotId'] ?>">

                <input type="hidden" name="auctionId"
                       value="<?= (int)$auctionId ?>">

                <button type="submit">Remove from Catalogue</button>

            </form>

        </div>

    <?php endforeach; ?>

    <a href="auctionBookings.html.php?id=<?= (int)$auctionId ?>">
        View Bookings
    </a>

</section>

<?php endTemplate("Auction"); ?>
