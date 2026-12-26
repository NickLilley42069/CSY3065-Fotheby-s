<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . "/../../php/auction/customerAuctions.php";

startTemplate();
?>
<nav>
    <p>Home</p>
    <a href="index.html.php">Home</a>
    <p>Auction/item list</p>
    <a href="auctions.html.php">Auctions</a>
    <a href="catalogue.html.php">Catalogue</a>
    <p>contact/about</p>
    <a href="contact.html.php">Contact</a>
    <a href="aboutUs.html.php">about Us</a>
    <p>item specific</p>
    <a href="item.html.php">item</a>

    <p>Login</p>
    <a href="../login.html.php">login</a>
</nav>

<input type="text" placeholder="Search"></input>

<?php if (empty($auctions)): ?>
    <p>No auctions have been created yet.</p>
<?php endif; ?>

<section class="auctionGrid">

    <?php foreach ($auctions as $auction): ?>

        <a href="catalogue.html.php?id=<?= $auction['auctionId'] ?>">
            View Auction & Catalogue
        </a>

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
endTemplate("Auction");
?>