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
<!-- I want to make the h1 show as a custom Auction Name-->
<section>
    <h1>Auction </h1>
    <h3>Date</h3>
    <h3>Time</h3>
    <h3>Location</h3>
</section>

<input type="text" placeholder="Search"></input>

<section>
    <p>Grid layout of all items</p>
    <div>
        <p>Item Name</p>
        <p>Item Price</p>
        <p>Item Category</p>
    </div>
</section>
<!--Button to create a new Item -->
<section></section>


<p>What should we do today?</p>

<?php
endTemplate("Item Management");
?>