<?php

require_once __DIR__ . '/../../database/dbConnect.php';

// Retrieve all item categories from the database
$sql = "SELECT categoryId, categoryName
        FROM Category
        ORDER BY categoryName ASC";

$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve submitted form data
    $sellerFirstName = trim($_POST['sellerFirstName'] ?? '');
    $sellerLastName = trim($_POST['sellerLastName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phoneNumber = trim($_POST['phoneNumber'] ?? '') ?: null;

    $itemName = trim($_POST['itemName'] ?? '');
    $artistName = trim($_POST['artistName'] ?? '') ?: null;
    $categoryId = filter_var(
        $_POST['categoryId'] ?? '',
        FILTER_VALIDATE_INT
    );
    $itemDescription = trim($_POST['itemDescription'] ?? '');
    $itemProvenance = trim($_POST['itemProvenance'] ?? '') ?: null;
    $estimatedValue = $_POST['estimatedValue'] ?? '';
    $estimatedValue = $estimatedValue === '' ? null : $estimatedValue;

    $enquiryStatus = "Pending";

    // Basic server-side validation
    if (
        $sellerFirstName === '' ||
        $sellerLastName === '' ||
        $itemName === '' ||
        $itemDescription === '' ||
        !$categoryId ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        exit("Please provide valid enquiry details.");
    }

    if ($estimatedValue !== null &&
        (!is_numeric($estimatedValue) || $estimatedValue < 0)) {
        exit("Please provide a valid estimated value.");
    }

    try {

        $pdo->beginTransaction();

        // Insert seller enquiry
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
            $enquiryStatus
        ]);

        // Retrieve the generated enquiry ID
        $enquiryId = $pdo->lastInsertId();

        // Insert associated contact information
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

        // Commit both insertions
        $pdo->commit();

        // Redirect customer back to the enquiry form
        header("Location: /templates/customer/sellWithUs.html.php?success=1");
        exit;

    } catch (PDOException $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log($e->getMessage());

        echo "Enquiry submission failed.";
    }

    exit;
}