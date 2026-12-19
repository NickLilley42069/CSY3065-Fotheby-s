<?php
require_once __DIR__ . "/includes/templateHelper.php";

startTemplate();
?>
<nav>
    <p>Overall Auction/Item page</p>
    <a href="manageAuctions.html.php">Auctions</a>
    <a href="manageItems.html.php">Items</a>
    <p>Individual Auction/Item page</p>
    <a href="auction.html.php">Auction</a>
    <a href="item.html.php">Auction</a>
    <p>manage Auction/Item page</p>
    <a href="auctionConfig.html.php">Auction</a>
    <a href="itemConfig.html.php">Auction</a>
</nav>
<!-- I want to make a custom welcome message here-->
<h1>Welcome back </h1>

<p>What should we do today?</p>

<?php
endTemplate("Dashboard");
?>