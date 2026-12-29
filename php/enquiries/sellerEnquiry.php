<?php

require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/../functions/id.php';
require_once __DIR__ . '/../functions/enquiryFunctions.php';

// Retrieve item categories
$categories = getEnquiryCategories($pdo);

// Process enquiry submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve seller details
    $sellerFirstName = trim(getPostValue('sellerFirstName'));
    $sellerLastName = trim(getPostValue('sellerLastName'));
    $email = trim(getPostValue('email'));
    $phoneNumber = trim(getPostValue('phoneNumber'));

    // Retrieve item details
    $itemName = trim(getPostValue('itemName'));
    $artistName = trim(getPostValue('artistName'));
    $categoryId = getPostId('categoryId');
    $itemDescription = trim(getPostValue('itemDescription'));
    $itemProvenance = trim(getPostValue('itemProvenance'));
    $estimatedValue = getPostValue('estimatedValue');

    // Set optional fields to null when empty
    if ($phoneNumber === '') {
        $phoneNumber = null;
    }

    if ($artistName === '') {
        $artistName = null;
    }

    if ($itemProvenance === '') {
        $itemProvenance = null;
    }

    if ($estimatedValue === '') {
        $estimatedValue = null;
    }

    // Validate required fields
    if ($sellerFirstName === '' ||
        $sellerLastName === '' ||
        $itemName === '' ||
        $itemDescription === '' ||
        $email === '') {

        exit("Please provide valid enquiry details.");
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        exit("Invalid email address.");
    }

    // Validate estimated value
    if ($estimatedValue !== null) {

        if (!is_numeric($estimatedValue) || $estimatedValue < 0) {
            exit("Please provide a valid estimated value.");
        }
    }

    try {

        $pdo->beginTransaction();

        // Create seller enquiry
        $enquiryId = createEnquiry(
            $pdo,
            $categoryId,
            $sellerFirstName,
            $sellerLastName,
            $itemName,
            $artistName,
            $itemDescription,
            $itemProvenance,
            $estimatedValue
        );

        // Save contact details
        saveEnquiryContact(
            $pdo,
            $enquiryId,
            $email,
            $phoneNumber
        );

        // Save database changes
        $pdo->commit();

        header("Location: /templates/customer/sellWithUs.html.php?success=1");
        exit;

    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        exit("Enquiry submission failed.");
    }
}