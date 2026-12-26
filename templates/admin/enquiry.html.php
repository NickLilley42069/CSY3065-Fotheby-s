<?php

require_once __DIR__ . '/includes/templateHelper.php';
require_once __DIR__ . '/../../php/enquiries/viewEnquiry.php';

startTemplate();
?>

<a href="manageEnquiries.html.php">Back to Enquiries</a>

<h1>Enquiry #<?= $enquiry['enquiryId'] ?></h1>

<h2>Seller Details</h2>

<p>First Name: <?= htmlspecialchars($enquiry['sellerFirstName']) ?></p>

<p>Last Name: <?= htmlspecialchars($enquiry['sellerLastName']) ?></p>

<p>Email: <?= htmlspecialchars($enquiry['email'] ?? 'Not provided') ?></p>

<p>Telephone: <?= htmlspecialchars($enquiry['phoneNumber'] ?? 'Not provided') ?></p>

<h2>Item Details</h2>

<p>Item Name: <?= htmlspecialchars($enquiry['itemName']) ?></p>

<p>Artist: <?= htmlspecialchars($enquiry['artistName'] ?? 'Unknown') ?></p>

<p>Category: <?= htmlspecialchars($enquiry['categoryName']) ?></p>

<p>Description: <?= htmlspecialchars($enquiry['itemDescription']) ?></p>

<p>Provenance: <?= htmlspecialchars($enquiry['itemProvenance'] ?? 'Not provided') ?></p>

<p>Estimated Value:
    <?= $enquiry['estimatedValue'] !== null
        ? '£' . number_format($enquiry['estimatedValue'], 2)
        : 'Not provided' ?>
</p>

<h2>Enquiry Details</h2>

<p>Submission Date: <?= htmlspecialchars($enquiry['submissionDate']) ?></p>

<form action="../../php/updateEnquiry.php" method="POST">

    <input type="hidden" name="enquiryId"
           value="<?= $enquiry['enquiryId'] ?>">

    <label for="enquiryStatus">Enquiry Status</label>

    <select name="enquiryStatus" id="enquiryStatus">

        <?php
        $statuses = ["Pending", "Under Review", "Accepted", "Rejected"];

        foreach ($statuses as $status):
        ?>

            <option value="<?= $status ?>"
                <?= $enquiry['enquiryStatus'] === $status
                    ? 'selected' : '' ?>>
                <?= $status ?>
            </option>

        <?php endforeach; ?>

    </select>

    <button type="submit">Update Status</button>

</form>

<?php
endTemplate("View Enquiry");
?>