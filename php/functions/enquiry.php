<?php

// Retrieve all seller enquiries
function getEnquiries($pdo) {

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
            ORDER BY SellerEnquiry.submissionDate DESC";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
}

// Retrieve item categories
function getEnquiryCategories($pdo) {

    $sql = "SELECT categoryId, categoryName
            FROM Category
            ORDER BY categoryName ASC";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
}

// Create seller enquiry
function createEnquiry($pdo, $categoryId, $sellerFirstName,
    $sellerLastName, $itemName, $artistName, $itemDescription,
    $itemProvenance, $estimatedValue) {

    $sql = "INSERT INTO SellerEnquiry (
                categoryId,
                sellerFirstName,
                sellerLastName,
                itemName,
                artistName,
                itemDescription,
                itemProvenance,
                estimatedValue,
                enquiryStatus
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $categoryId,
        $sellerFirstName,
        $sellerLastName,
        $itemName,
        $artistName,
        $itemDescription,
        $itemProvenance,
        $estimatedValue,
        'Pending'
    ]);

    return $pdo->lastInsertId();
}

// Save enquiry contact details
function saveEnquiryContact($pdo, $enquiryId, $email, $phoneNumber) {

    $sql = "INSERT INTO ContactType (
                enquiryId,
                email,
                phoneNumber
            ) VALUES (?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $enquiryId,
        $email,
        $phoneNumber
    ]);
}

// Update seller enquiry status
function updateEnquiryStatus($pdo, $enquiryId, $enquiryStatus) {

    $sql = "UPDATE SellerEnquiry
            SET enquiryStatus = ?
            WHERE enquiryId = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$enquiryStatus, $enquiryId]);
}

// Retrieve an individual enquiry
function getEnquiry($pdo, $enquiryId) {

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

    return $stmt->fetch();
}

// Validate valuation meeting details
function validateMeeting($meetingDate, $meetingTime, $meetingLocation) {

    if ($meetingDate === '' ||
        $meetingTime === '' ||
        $meetingLocation === '') {

        exit("Please complete all meeting details.");
    }

    $meetingDateTime = strtotime($meetingDate . ' ' . $meetingTime);

    if ($meetingDateTime === false || $meetingDateTime <= time()) {
        exit("Please select a valid future meeting date and time.");
    }

    if (date('Y-m-d H:i', $meetingDateTime) !==
        $meetingDate . ' ' . $meetingTime) {

        exit("Invalid meeting date or time.");
    }

    if (strlen($meetingLocation) > 255) {
        exit("Meeting location is too long.");
    }
}

// Store enquiry response
function createEnquiryResponse($pdo, $enquiryId, $adminId, $responseMessage) {

    $sql = "INSERT INTO EnquiryResponse (
                enquiryId,
                adminId,
                responseMessage
            ) VALUES (?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $enquiryId,
        $adminId,
        $responseMessage
    ]);
}

// Create valuation meeting
function createValuationMeeting($pdo, $enquiryId, $adminId,
    $meetingDate, $meetingTime, $meetingLocation) {

    $sql = "INSERT INTO ValuationMeeting (
                enquiryId,
                adminId,
                meetingDate,
                meetingTime,
                meetingLocation,
                meetingStatus
            ) VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $enquiryId,
        $adminId,
        $meetingDate,
        $meetingTime,
        $meetingLocation,
        'Pending'
    ]);
}

// Retrieve previous enquiry responses
function getEnquiryResponses($pdo, $enquiryId) {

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

    return $stmt->fetchAll();
}