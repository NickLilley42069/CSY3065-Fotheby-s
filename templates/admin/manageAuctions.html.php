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
<!-- A list of Auctions-->
<!--I want to make it appear as a list so the admin can click on it to view it and it opens in a view page BUT then on that view page, I -->
<h1>Auctions</h1>
<!--Button to create a new Auction -->
<section>
    <button><a href="auctionConfig.html.php" >Create a New Auction</a></button>
</section>

<input type="text" placeholder="Search"></input>

<section>
    <p>Grid layout of all auctions</p>
    <div>
        <p>Auction Name</p>
        <p>Auction Date</p>
        <p>Auction Time</p>
        <p>Auction Location</p>
    </div>
</section>

<?php
endTemplate("Auction Management");
?>