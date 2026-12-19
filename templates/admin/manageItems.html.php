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
<!-- I want to make the h1 show as a custom Auction Name-->
<section>
    <h1>Auction </h1>
    <h3>Date</h3>
    <h3>Time</h3>
    <h3>Location</h3>
</section>


<h2>Items</h2>
<!--Button to create a new Item -->
<section></section>


<p>What should we do today?</p>

<?php
endTemplate("Dashboard");
?>