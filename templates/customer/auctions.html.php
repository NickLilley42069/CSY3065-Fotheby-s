<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . "/../../php/auction/customerAuctions.php";

startTemplate();
?>


<input type="text" placeholder="Search"></input>

<?php if (empty($auctions)): ?>
    <p>No auctions have been created yet.</p>
<?php endif; ?>

<section class="auctionGrid">

    <?php foreach ($auctions as $auction): ?>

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

        <a href="catalogue.html.php?id=<?= $auction['auctionId'] ?>">
            View Auction & Catalogue
        </a>

    <?php endforeach; ?>

</section>

<?php
endTemplate("Auction");
?>