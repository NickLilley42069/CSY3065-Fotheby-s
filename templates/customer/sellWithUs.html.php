<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . "../../../php/sellerEnquiry.php";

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

<h1>Sell with Us</h1>

<label for="categoryId">Item Category</label>

<select name="categoryId" id="categoryId" required>
    <option value="">Select a category</option>

    <?php foreach ($categories as $category): ?>
        <option value="<?= $category['categoryId'] ?>">
            <?= htmlspecialchars($category['categoryName']) ?>
        </option>
    <?php endforeach; ?>

</select>

<?php
endTemplate("Home");
?>