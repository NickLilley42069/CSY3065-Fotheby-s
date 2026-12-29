<?php

require_once __DIR__ . '/includes/templateHelper.php';
require_once __DIR__ . '/../../php/enquiries/manageEnquiry.php';

startTemplate();
?>



<h1>Manage Seller Enquiries</h1>

<table>
    <thead>
        <tr>
            <th>Enquiry ID</th>
            <th>Seller Name</th>
            <th>Item Name</th>
            <th>Category</th>
            <th>Estimated Value</th>
            <th>Submission Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($enquiries as $enquiry): ?>
            <tr>
                <td><?= $enquiry['enquiryId'] ?></td>

                <td>
                    <?= htmlspecialchars($enquiry['sellerFirstName']) ?>
                    <?= htmlspecialchars($enquiry['sellerLastName']) ?>
                </td>

                <td><?= htmlspecialchars($enquiry['itemName']) ?></td>

                <td><?= htmlspecialchars($enquiry['categoryName']) ?></td>

                <td>
                    <?= $enquiry['estimatedValue'] !== null
                        ? '£' . number_format($enquiry['estimatedValue'], 2)
                        : 'Not provided' ?>
                </td>

                <td><?= htmlspecialchars($enquiry['submissionDate']) ?></td>

                <td><?= htmlspecialchars($enquiry['enquiryStatus']) ?></td>

                <td>
                    <a href="enquiry.html.php?id=<?= $enquiry['enquiryId'] ?>">
                        View Enquiry
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php
endTemplate("Manage Enquiries");
?>