<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . "/../../php/auction/viewAuction.php";

startTemplate();
?>


<input type="text" placeholder="Search"></input>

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
        <p>No items are currently available in this catalogue.</p>
    <?php endif; ?>

    <?php foreach ($lots as $lot): ?>

        <div class="lotCard">

            <h3>Lot <?= (int)$lot['lotNumber'] ?></h3>

            <?php if (!empty($lot['imagePath'])): ?>

                <img
                    src="<?= htmlspecialchars($lot['imagePath']) ?>"
                    alt="<?= htmlspecialchars($lot['itemTitle']) ?>"
                    class="itemImage">

            <?php endif; ?>

            <h4><?= htmlspecialchars($lot['itemTitle']) ?></h4>

            <p>
                Artist: <?= htmlspecialchars($lot['artistName'] ?? 'Unknown Artist') ?>
            </p>

            <p>
                Estimate:
                £<?= htmlspecialchars($lot['lowerEstimate']) ?>
                -
                £<?= htmlspecialchars($lot['upperEstimate']) ?>
            </p>

            <a href="item.html.php?id=<?= (int)$lot['itemId'] ?>">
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