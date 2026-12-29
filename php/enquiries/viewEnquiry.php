<?php

require_once __DIR__ . '/../../database/dbConnect.php';

// Retrieve enquiry ID from the URL
$enquiryId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$enquiryId || $enquiryId < 1) {
    exit("Invalid enquiry ID.");
}

// Retrieve enquiry and associated information
$sql = "SELECT
            SellerEnquiry.*,
            ContactType.email,
            ContactType.phoneNumber,
            Category.categoryName
        FROM SellerEnquiry
        LEFT JOIN ContactType
            ON SellerEnquiry.enquiryId = ContactType.enquiryId
        INNER JOIN Category
            ON SellerEnquiry.categoryId = Category.categoryId
        WHERE SellerEnquiry.enquiryId = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$enquiryId]);

$enquiry = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$enquiry) {
    exit("Enquiry not found.");
}

// Submit enquiry response
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['submitResponse'])) {

    // Temporary administrator ID
    $adminId = 1;

    $enquiryStatus = $_POST['enquiryStatus'] ?? '';
    $responseMessage = trim($_POST['responseMessage'] ?? '');

    $allowedStatuses = [
        "Valuation Invited",
        "Rejected"
    ];

    // Validate enquiry decision
    if (!in_array($enquiryStatus, $allowedStatuses, true)) {
        exit("Invalid enquiry decision.");
    }

    if ($responseMessage === '') {
        exit("Please enter a response message.");
    }

    // Validate valuation meeting details
    if ($enquiryStatus === "Valuation Invited") {

        $meetingDate = $_POST['meetingDate'] ?? '';
        $meetingTime = $_POST['meetingTime'] ?? '';
        $meetingLocation = trim($_POST['meetingLocation'] ?? '');

        if ($meetingDate === ''
            || $meetingTime === ''
            || $meetingLocation === '') {

            exit("Please complete all meeting details.");
        }

        $meetingDateTime = DateTime::createFromFormat(
            '!Y-m-d H:i',
            $meetingDate . ' ' . $meetingTime
        );

        if (!$meetingDateTime
            || $meetingDateTime->format('Y-m-d H:i')
                !== $meetingDate . ' ' . $meetingTime
            || $meetingDateTime <= new DateTime()) {

            exit("Please select a valid future meeting date and time.");
        }

        if (mb_strlen($meetingLocation) > 255) {
            exit("Meeting location is too long.");
        }
    }

    try {

        $pdo->beginTransaction();

        // Store enquiry response
        $sql = "INSERT INTO EnquiryResponse (
                    enquiryId,
                    adminId,
                    responseMessage
                )
                VALUES (?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $enquiryId,
            $adminId,
            $responseMessage
        ]);

        // Create valuation meeting if invited
        if ($enquiryStatus === "Valuation Invited") {

            $sql = "INSERT INTO ValuationMeeting (
                        enquiryId,
                        adminId,
                        meetingDate,
                        meetingTime,
                        meetingLocation,
                        meetingStatus
                    )
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $enquiryId,
                $adminId,
                $meetingDate,
                $meetingTime,
                $meetingLocation,
                "Pending"
            ]);
        }

        // Update enquiry status
        $sql = "UPDATE SellerEnquiry
                SET enquiryStatus = ?
                WHERE enquiryId = ?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $enquiryStatus,
            $enquiryId
        ]);

        $pdo->commit();

        header("Location: ?id=" . $enquiryId);
        exit;

    } catch (PDOException $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log($e->getMessage());

        exit("Unable to submit enquiry response.");
    }
}

// Retrieve previous enquiry responses
$sql = "SELECT
            responseId,
            adminId,
            responseMessage,
            responseDate
        FROM EnquiryResponse
        WHERE enquiryId = ?
        ORDER BY responseDate DESC, responseId DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$enquiryId]);

$responses = $stmt->fetchAll(PDO::FETCH_ASSOC);