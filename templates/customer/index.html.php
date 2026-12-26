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
    <p>Contact/About</p>
    <a href="contact.html.php">Contact</a>
    <a href="aboutUs.html.php">about Us</a>
    <p>item specific</p>
    <a href="item.html.php">item</a>

    <p>Login</p>
    <a href="../login.html.php">login</a>
</nav>
<link rel="stylesheet" href="css/index.css">

<h1>Welcome to Fotheby's</h1>

<!-- Image carousel of Fotheby's or recent auction events -->
<!--<img src="/assets/images/houseOfCommons.png" height="500px" width="750px">
<img src="/assets/images/watchType.png" height="500px" width="750px"> 
<img src="/assets/images/kaws.png" height="500px" width="750px"> -->
<img src="/assets/images/JacobMajestic.png" height="500px" width="750px">

<p>Explore our upcoming auctions.</p>

<?php
endTemplate("Home");
?>