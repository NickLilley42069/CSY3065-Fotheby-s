<?php
require_once __DIR__ . '/../../database/dbConnect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $enquiryId = filter_input(INPUT_POST, 'enquiryId', FILTER_VALIDATE_INT);
    $enquiryStatus = $_POST['enquiryStatus'] ?? '';

    $allowedStatuses = [
        "Pending",
        "Under Review",
        "Accepted",
        "Rejected"
    ];

    // Validate submitted data
    if (!$enquiryId || $enquiryId < 1 ||
        !in_array($enquiryStatus, $allowedStatuses, true)) {
        exit("Invalid enquiry details.");
    }

    // Update the enquiry status
    $sql = "UPDATE SellerEnquiry
            SET enquiryStatus = ?
            WHERE enquiryId = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$enquiryStatus, $enquiryId]);

    // Redirect back to the enquiry page
    header("Location: ../templates/admin/enquiry.html.php?id=" . $enquiryId);
    exit;
}