<?php
require_once __DIR__ . "/includes/templateHelper.php";

startTemplate();
?>
<nav>
    <p>Dashboard</p>
    <a href="adminIndex.html.php">Dashboard</a>
    <p>Overall Auction/Item page</p>
    <a href="manageAuctions.html.php">Auctions</a>
    <a href="manageItems.html.php">Items</a>
    <p>Individual Auction/Item page</p>
    <a href="auction.html.php">Auction</a>
    <a href="item.html.php">Item</a>
    <p>manage Auction/Item page</p>
    <a href="auctionConfig.html.php">Auction Config</a>
    <a href="itemConfig.html.php">Item Config</a>

    <p>login</p>
    <a href="../login.html.php">login</a>
</nav>

<!--This will be a dual-sided page WHERE if this is an editted auction, it will be selected via id's and prefill the boxes but if its not, it will be blank -->

<form action="/auctionConfig.php" method="post">
<!-- -->
    <label for="auctionName">Auction Name</label>
        <input type="text" name="auctionName" id="auctionName">
    <!--Drop down to decide categories OR an other box that will be optional to choose a new category-->
    <label for="auctionCategory">Category</label>
        <select name="auctionName">
            <option value="1">Category One</option>
            <option value="2">Category Two</option>
            <option value="3">Category Three</option>
            <option value="4">Category Four</option>
        </select>
    <input type="submit" value="submit">
</form>


<?php
endTemplate("Auction Configuration");
?>