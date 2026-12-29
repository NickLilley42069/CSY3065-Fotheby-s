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
    <button><a href="auctionConfig.html.php" >Create a New Auction</a></button>
</section>

<input type="text" placeholder="Search"></input>

<?php if (empty($auctions)): ?>
    <p>No auctions have been created yet.</p>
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