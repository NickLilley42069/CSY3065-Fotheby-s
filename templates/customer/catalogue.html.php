<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . "/../../php/auction/viewAuction.php";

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

    <a href="booking.html.php?id=<?= $auction['auctionId'] ?>">
    Book Attendance
</a>

<?php
endTemplate("Catalogue");
?>