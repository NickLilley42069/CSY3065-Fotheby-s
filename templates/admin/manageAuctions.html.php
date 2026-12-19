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
<!-- A list of Auctions-->
<!--I want to make it appear as a list so the admin can click on it to view it and it opens in a view page BUT then on that view page, I -->
<h1>Auctions</h1>
<!--Button to create a new Auction -->
<section>
    <button><a href="auctionConfig.html.php" >Create a New Auction</a></button>
</section>

<section>

</section>

<?php
endTemplate("Dashboard");
?>