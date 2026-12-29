<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . "/../../php/auction/configAuction.php";

startTemplate();
?>




<?php if (!empty($auction['auctionId'])): ?>
    <h1>Edit Auction</h1>
<?php else: ?>
    <h1>Create Auction</h1>
<?php endif; ?>

<?php if (($_GET['success'] ?? '') === '1'): ?>
    <div class="successMessage">
        Auction successfully created!
    </div>
<?php endif; ?>

<?php if (($_GET['updated'] ?? '') === '1'): ?>
    <div class="successMessage">
        Auction successfully updated!
    </div>
<?php endif; ?>

<form action="/php/auction/configAuction.php" method="POST">

    <!-- Identify the auction being edited -->
    <input type="hidden" name="auctionId"
        value="<?= htmlspecialchars($auction['auctionId']) ?>">

    <!-- Auction Name -->
    <label>Auction Name</label>
    <input type="text" name="auctionName"
        value="<?= htmlspecialchars($auction['auctionName']) ?>"
        required>

    <!-- Auction Description -->
    <label>Auction Description</label>
    <textarea name="auctionDescription" required><?= htmlspecialchars($auction['auctionDescription']) ?></textarea>

    <!-- Category -->
    <label>Item Category</label>
    <select name="categoryId" required>
        <option value="">Select a category</option>

        <?php foreach ($categories as $category): ?>
            <option value="<?= $category['categoryId'] ?>"
                <?= $auction['categoryId'] == $category['categoryId'] ? 'selected' : '' ?>>

                <?= htmlspecialchars($category['categoryName']) ?>

            </option>
        <?php endforeach; ?>
    </select>

    <!-- Auction Type -->
    <label>Auction Type</label>
    <select name="auctionTypeId" required>
        <option value="">Select an auction type</option>

        <?php foreach ($auctionTypes as $auctionType): ?>
            <option value="<?= $auctionType['auctionTypeId'] ?>"
                <?= $auction['auctionTypeId'] == $auctionType['auctionTypeId'] ? 'selected' : '' ?>>

                <?= htmlspecialchars($auctionType['typeName']) ?>

            </option>
        <?php endforeach; ?>
    </select>

    <!-- Branch -->
    <label>Branch</label>
    <select name="branchId" required>
        <option value="">Select a branch</option>

        <?php foreach ($branches as $branch): ?>
            <option value="<?= $branch['branchId'] ?>"
                <?= $auction['branchId'] == $branch['branchId'] ? 'selected' : '' ?>>

                <?= htmlspecialchars($branch['branchName']) ?>

            </option>
        <?php endforeach; ?>
    </select>

    <!-- Session -->
    <label>Auction Session</label>
    <select name="sessionTypeId" required>
        <option value="">Select a session</option>

        <?php foreach ($sessions as $session): ?>
            <option value="<?= $session['sessionTypeId'] ?>"
                <?= $auction['sessionTypeId'] == $session['sessionTypeId'] ? 'selected' : '' ?>>

                <?= htmlspecialchars($session['sessionName']) ?>

            </option>
        <?php endforeach; ?>
    </select>

    <!-- Auction Date -->
    <label>Auction Date</label>
    <input type="date" name="auctionDate"
        value="<?= htmlspecialchars($auction['auctionDate']) ?>"
        required>

    <!-- Auction Status -->
    <?php if (empty($auction['auctionId'])): ?>

        <p>Auction Status: Pending</p>

    <?php elseif ($auction['auctionStatus'] === 'Completed'): ?>

        <p>Auction Status: Completed</p>

    <?php else: ?>

        <label>Auction Status</label>

        <select name="auctionStatus" required>

            <?php foreach (['Pending', 'Published', 'Cancelled'] as $status): ?>

                <option value="<?= $status ?>"
                    <?= $auction['auctionStatus'] === $status
                        ? 'selected' : '' ?>>

                    <?= $status ?>

                </option>

            <?php endforeach; ?>

        </select>

<?php endif; ?>

    <!-- Change the button depending on the operation -->
    <?php if (!empty($auction['auctionId'])): ?>

        <input type="submit" value="Update Auction">

        <a href="auction.html.php?id=<?= $auction['auctionId'] ?>">
            Cancel
        </a>

    <?php else: ?>

        <input type="submit" value="Create Auction">

    <?php endif; ?>

</form>

<?php
endTemplate("Auction Configuration");
?>
