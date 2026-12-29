<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . '/../../php/items/configItem.php';

startTemplate();
?>



<h1>Create New Item</h1>

<form method="POST" enctype="multipart/form-data">

    <h2>Item Details</h2>

    <label for="categoryId">Category</label>
    <select name="categoryId" id="categoryId" required>
        <option value="">Select Category</option>

        <?php foreach ($categories as $category): ?>
            <option value="<?= $category['categoryId'] ?>">
                <?= htmlspecialchars($category['categoryName']) ?>
            </option>
        <?php endforeach; ?>

    </select>

    <label for="clientId">Seller</label>
    <select name="clientId" id="clientId" required>
        <option value="">Select Seller</option>

        <?php foreach ($clients as $client): ?>
            <option value="<?= $client['clientId'] ?>">
                <?= htmlspecialchars(
                    $client['clientFirstName'] . ' ' .
                    $client['clientLastName']
                ) ?>
            </option>
        <?php endforeach; ?>

    </select>

    <label for="itemReference">Item Reference</label>
    <input type="text" name="itemReference" id="itemReference" required>

    <label for="itemTitle">Item Title</label>
    <input type="text" name="itemTitle" id="itemTitle" required>

    <label for="artistName">Artist Name</label>
    <input type="text" name="artistName" id="artistName">

    <label for="itemPeriod">Item Period</label>
    <input type="text" name="itemPeriod" id="itemPeriod">

    <label for="itemDescription">Description</label>
    <textarea name="itemDescription" id="itemDescription"></textarea>

    <label for="itemCondition">Condition</label>
    <textarea name="itemCondition" id="itemCondition"></textarea>

    <label for="itemProvenance">Provenance</label>
    <textarea name="itemProvenance" id="itemProvenance"></textarea>

    <label for="itemAuthenticity">Authenticity</label>
    <textarea name="itemAuthenticity" id="itemAuthenticity"></textarea>

    <h2>Item Metrics</h2>

    <label for="itemHeight">Height (cm)</label>
    <input type="number" name="itemHeight" id="itemHeight"
        step="0.001" min="0">

    <label for="itemWidth">Width (cm)</label>
    <input type="number" name="itemWidth" id="itemWidth"
        step="0.001" min="0">

    <label for="itemDepth">Depth (cm)</label>
    <input type="number" name="itemDepth" id="itemDepth"
        step="0.001" min="0">

    <label for="itemWeight">Weight (kg)</label>
    <input type="number" name="itemWeight" id="itemWeight"
        step="0.001" min="0">

    <label for="itemMedium">Medium</label>
    <input type="text" name="itemMedium" id="itemMedium">

    <label for="itemMaterial">Material</label>
    <input type="text" name="itemMaterial" id="itemMaterial">

    <fieldset>
        <legend>Is the item framed?</legend>

        <input type="radio" name="itemFrame"
            id="frameYes" value="Yes" required>
        <label for="frameYes">Yes</label>

        <input type="radio" name="itemFrame"
            id="frameNo" value="No">
        <label for="frameNo">No</label>
    </fieldset>

    <h2>Item Images</h2>

    <label for="itemImages">Upload Images</label>

    <input type="file"
       name="itemImages[]"
       id="itemImages"
       accept="image/jpeg,image/png,image/webp"
       multiple>

    <button type="submit">Create Item</button>

</form>


<?php
endTemplate("Item Configuration");
?>
