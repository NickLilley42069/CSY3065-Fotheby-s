<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . "/../../php/auction/configAuction.php";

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

<?php if (isset($_GET['success']) && $_GET['success'] === '1'): ?>

    <div class="successMessage">
        Your enquiry has been submitted successfully.
        A member of our team will be in contact shortly.
    </div>

<?php endif; ?>

<form action="/php/auction/configAuction.php" method="POST">
<!-- -->
    <label>Auction Name</label>
        <input type="text" name="auctionName" required>

    <label>Auction Description</label>
        <textarea name="auctionDescription" required></textarea>

    <!--Drop down to decide categories OR an other box that will be optional to choose a new category-->
      <label>Item Category</label>
    <select name="categoryId" required>
        <option value="">Select a category</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= $category['categoryId'] ?>">
                <?= htmlspecialchars($category['categoryName']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Auction Type</label>
    <select name="auctionTypeId" required>
        <option value="">Select an auction type</option>
        <?php foreach ($auctionTypes as $auctionType): ?>
            <option value="<?= $auctionType['auctionTypeId'] ?>">
                <?= htmlspecialchars($auctionType['typeName']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Branch</label>
    <select name="branchId" required>
        <option value="">Select a branch</option>
        <?php foreach ($branches as $branch): ?>
            <option value="<?= $branch['branchId'] ?>">
                <?= htmlspecialchars($branch['branchName']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Auction Session</label>
    <select name="sessionTypeId" required>
        <option value="">Select a session</option>
        <?php foreach ($sessions as $session): ?>
            <option value="<?= $session['sessionTypeId'] ?>">
                <?= htmlspecialchars($session['sessionName']) ?>
            </option>
        <?php endforeach; ?>
        
    <label>Auction Date</label>
        <input type="date" name="auctionDate" required>

    <label>Auction Status</label>
    <select name="auctionStatus" required>
        <option value="Draft">Draft</option>
        <option value="Published">Published</option>
        <option value="Completed">Completed</option>
        <option value="Cancelled">Cancelled</option>
    </select>

    <input type="submit" value="submit">
</form>


<?php
endTemplate("Auction Configuration");
?>