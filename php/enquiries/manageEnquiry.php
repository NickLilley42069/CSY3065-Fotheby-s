<?php

require_once __DIR__ . '/../../database/dbConnect.php';

// Retrieve all seller enquiries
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
$enquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);