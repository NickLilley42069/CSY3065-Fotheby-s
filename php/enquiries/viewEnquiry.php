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