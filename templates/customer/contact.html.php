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

<?php
endTemplate("Contact Us");
?>