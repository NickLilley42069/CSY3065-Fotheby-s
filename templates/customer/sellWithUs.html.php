<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . "../../../php/enquiries/sellerEnquiry.php";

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

<?php if (isset($_GET['success']) && $_GET['success'] === '1'): ?>

    <div class="successMessage">
        Your enquiry has been submitted successfully.
        A member of our team will be in contact shortly.
    </div>

<?php endif; ?>

<form action="../../php/enquiries/sellerEnquiry.php" method="POST">

    <h2>Personal Details</h2>

    <label>First Name</label>
    <input type="text" name="sellerFirstName" required>

    <label>Last Name</label>
    <input type="text" name="sellerLastName" required>

    <label>Email Address</label>
    <input type="email" name="email" required>

    <label>Telephone Number</label>
    <input type="tel" name="phoneNumber">

    <h2>Item Details</h2>

    <label>Item Name</label>
    <input type="text" name="itemName" required>

    <label>Artist Name</label>
    <input type="text" name="artistName">

    <label>Item Category</label>
    <select name="categoryId" required>
        <option value="">Select a category</option>

        <?php foreach ($categories as $category): ?>
            <option value="<?= $category['categoryId'] ?>">
                <?= htmlspecialchars($category['categoryName']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Item Description</label>
    <textarea name="itemDescription" required></textarea>

    <label>Item Provenance</label>
    <textarea name="itemProvenance"></textarea>

    <label>Estimated Value (£)</label>
    <input type="number" name="estimatedValue" min="0" step="0.01">

    <button type="submit">Submit Enquiry</button>

</form>

<?php
endTemplate("Sell With Us");
?>