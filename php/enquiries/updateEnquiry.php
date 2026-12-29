<?php

require_once __DIR__ . '/../auth/requireAdmin.php';
require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/../functions/id.php';
require_once __DIR__ . '/../functions/enquiryFunctions.php';

// Process status update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve submitted details
    $enquiryId = getPostId('enquiryId');
    $enquiryStatus = getPostValue('enquiryStatus');

    // Validate enquiry status
    if ($enquiryStatus !== 'Pending' &&
        $enquiryStatus !== 'Under Review' &&
        $enquiryStatus !== 'Accepted' &&
        $enquiryStatus !== 'Rejected') {

        exit("Invalid enquiry status.");
    }

    // Update enquiry status
    updateEnquiryStatus($pdo, $enquiryId, $enquiryStatus);

    // Return to enquiry page
    header("Location: /templates/admin/enquiry.html.php?id=" . $enquiryId);
    exit;
}