<?php
require_once __DIR__ . "/includes/templateHelper.php";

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

<section>
    <p>Grid layout of all auctions</p>
    <div><a href="catalogue.html.php">View Auction</a>
        <p>Auction Name</p>
        <p>Auction Date</p>
        <p>Auction Time</p>
        <p>Auction Location</p>
    </div>
</section>


<?php
endTemplate("Auction");
?>