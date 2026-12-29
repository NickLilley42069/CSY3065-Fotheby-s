<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . '/../../php/items/configItem.php';

startTemplate();
?>

<?php if ($editing): ?>
    <h1>Edit Item</h1>
<?php else: ?>
    <h1>Create New Item</h1>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    <h2>Item Details</h2>

    <label for="categoryId">Category</label>
    <select name="categoryId" id="categoryId" required>
        <option value="">Select Category</option>

        <?php foreach ($categories as $category): ?>

            <option value="<?= $category['categoryId'] ?>"
                <?php if ($item['categoryId'] == $category['categoryId']): ?>
                    selected
                <?php endif; ?>>

                <?= htmlspecialchars($category['categoryName']) ?>

            </option>

        <?php endforeach; ?>

    </select>

    <label for="clientId">Seller</label>
    <select name="clientId" id="clientId" required>
        <option value="">Select Seller</option>

        <?php foreach ($clients as $client): ?>

            <option value="<?= $client['clientId'] ?>"
                <?php if ($item['clientId'] == $client['clientId']): ?>
                    selected
                <?php endif; ?>>

                <?= htmlspecialchars(
                    $client['clientFirstName'] . ' ' .
                    $client['clientLastName']
                ) ?>

            </option>

        <?php endforeach; ?>

    </select>

    <label for="itemReference">Item Reference</label>
    <input type="text" name="itemReference" id="itemReference"
        value="<?= htmlspecialchars((string)$item['itemReference']) ?>"
        required>

    <label for="itemTitle">Item Title</label>
    <input type="text" name="itemTitle" id="itemTitle"
        value="<?= htmlspecialchars((string)$item['itemTitle']) ?>"
        required>

    <label for="artistName">Artist Name</label>
    <input type="text" name="artistName" id="artistName"
        value="<?= htmlspecialchars((string)$item['artistName']) ?>">

    <label for="itemPeriod">Item Period</label>
    <input type="text" name="itemPeriod" id="itemPeriod"
        value="<?= htmlspecialchars((string)$item['itemPeriod']) ?>">

    <label for="itemDescription">Description</label>
    <textarea name="itemDescription" id="itemDescription"><?= htmlspecialchars((string)$item['itemDescription']) ?></textarea>

    <label for="itemCondition">Condition</label>
    <textarea name="itemCondition" id="itemCondition"><?= htmlspecialchars((string)$item['itemCondition']) ?></textarea>

    <label for="itemProvenance">Provenance</label>
    <textarea name="itemProvenance" id="itemProvenance"><?= htmlspecialchars((string)$item['itemProvenance']) ?></textarea>

    <label for="itemAuthenticity">Authenticity</label>
    <textarea name="itemAuthenticity" id="itemAuthenticity"><?= htmlspecialchars((string)$item['itemAuthenticity']) ?></textarea>

    <h2>Item Metrics</h2>

    <label for="itemHeight">Height (cm)</label>
    <input type="number" name="itemHeight" id="itemHeight"
        step="0.001" min="0"
        value="<?= htmlspecialchars((string)$item['itemHeight']) ?>">

    <label for="itemWidth">Width (cm)</label>
    <input type="number" name="itemWidth" id="itemWidth"
        step="0.001" min="0"
        value="<?= htmlspecialchars((string)$item['itemWidth']) ?>">

    <label for="itemDepth">Depth (cm)</label>
    <input type="number" name="itemDepth" id="itemDepth"
        step="0.001" min="0"
        value="<?= htmlspecialchars((string)$item['itemDepth']) ?>">

    <label for="itemWeight">Weight (kg)</label>
    <input type="number" name="itemWeight" id="itemWeight"
        step="0.001" min="0"
        value="<?= htmlspecialchars((string)$item['itemWeight']) ?>">

    <label for="itemMedium">Medium</label>
    <input type="text" name="itemMedium" id="itemMedium"
        value="<?= htmlspecialchars((string)$item['itemMedium']) ?>">

    <label for="itemMaterial">Material</label>
    <input type="text" name="itemMaterial" id="itemMaterial"
        value="<?= htmlspecialchars((string)$item['itemMaterial']) ?>">

    <fieldset>
        <legend>Is the item framed?</legend>

        <input type="radio" name="itemFrame"
            id="frameYes" value="Yes" required
            <?php if ($item['itemFrame'] === 'Yes'): ?>
                checked
            <?php endif; ?>>

        <label for="frameYes">Yes</label>

        <input type="radio" name="itemFrame"
            id="frameNo" value="No"
            <?php if ($item['itemFrame'] === 'No'): ?>
                checked
            <?php endif; ?>>

        <label for="frameNo">No</label>

    </fieldset>

    <?php if (!$editing): ?>

        <h2>Item Images</h2>

        <label for="itemImages">Upload Images</label>

        <input type="file"
            name="itemImages[]"
            id="itemImages"
            accept="image/jpeg,image/png,image/webp"
            multiple>

    <?php endif; ?>

    <?php if ($editing): ?>

        <button type="submit">Update Item</button>

    <?php else: ?>

        <button type="submit">Create Item</button>

    <?php endif; ?>

</form>

<?php
endTemplate("Item Configuration");
?>