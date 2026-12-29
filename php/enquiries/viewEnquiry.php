<?php

require_once __DIR__ . '/../auth/requireAdmin.php';
require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/../functions/id.php';
require_once __DIR__ . '/../functions/enquiry.php';

// Retrieve enquiry ID
$enquiryId = getId('id');

// Retrieve enquiry details
$enquiry = getEnquiry($pdo, $enquiryId);

if (!$enquiry) {
    exit("Enquiry not found.");
}

// Submit enquiry response
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['submitResponse'])) {

    // Retrieve logged-in administrator
    $adminId = $_SESSION['adminId'];

    // Retrieve submitted details
    $enquiryStatus = getPostValue('enquiryStatus');
    $responseMessage = trim(getPostValue('responseMessage'));

    // Validate enquiry decision
    if ($enquiryStatus !== 'Valuation Invited' &&
        $enquiryStatus !== 'Rejected') {

        exit("Invalid enquiry decision.");
    }

    // Validate response message
    if ($responseMessage === '') {
        exit("Please enter a response message.");
    }

    // Retrieve and validate meeting details
    if ($enquiryStatus === 'Valuation Invited') {

        $meetingDate = getPostValue('meetingDate');
        $meetingTime = getPostValue('meetingTime');
        $meetingLocation = trim(getPostValue('meetingLocation'));

        validateMeeting(
            $meetingDate,
            $meetingTime,
            $meetingLocation
        );
    }

    try {

        $pdo->beginTransaction();

        // Store enquiry response
        createEnquiryResponse(
            $pdo,
            $enquiryId,
            $adminId,
            $responseMessage
        );

        // Create valuation meeting if invited
        if ($enquiryStatus === 'Valuation Invited') {

            createValuationMeeting(
                $pdo,
                $enquiryId,
                $adminId,
                $meetingDate,
                $meetingTime,
                $meetingLocation
            );
        }

        // Update enquiry status
        updateEnquiryStatus($pdo, $enquiryId, $enquiryStatus);

        // Save database changes
        $pdo->commit();

        header("Location: ?id=" . $enquiryId);
        exit;

    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        exit("Unable to submit enquiry response.");
    }
}

// Retrieve previous responses
$responses = getEnquiryResponses($pdo, $enquiryId);