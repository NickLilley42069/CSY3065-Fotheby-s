<?php

require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/../functions/id.php';
require_once __DIR__ . '/../functions/booking.php';
require_once __DIR__ . '/../auction/completeAuctions.php';

completeAuctions($pdo);

// Retrieve auction ID
$auctionId = getId('id');

// Retrieve auction details
$auction = getBookingAuction($pdo, $auctionId);

if (!$auction) {
    exit("Auction is not available for booking.");
}

// Calculate remaining capacity
$totalCapacity = $auction['attendanceCapacity'];
$reservedSeats = getReservedSeats($pdo, $auctionId);
$availableSeats = getAvailableSeats($totalCapacity, $reservedSeats);

// Process booking submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve customer details
    $clientTitle = trim(getPostValue('clientTitle'));
    $clientFirstName = trim(getPostValue('clientFirstName'));
    $clientLastName = trim(getPostValue('clientLastName'));
    $email = trim(getPostValue('email'));
    $numberOfSeats = getPostId('numberOfSeats');
    $catalogueBool = getPostValue('catalogueBool');

    // Validate customer details
    if (empty($clientTitle) ||
        empty($clientFirstName) ||
        empty($clientLastName) ||
        empty($email)) {

        exit("Please provide valid customer details.");
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        exit("Invalid email address.");
    }

    if ($catalogueBool !== '1' && $catalogueBool !== '0') {
        exit("Please select a catalogue preference.");
    }

    try {

        $pdo->beginTransaction();

        // Lock auction and retrieve capacity
        $capacity = lockAuctionCapacity($pdo, $auctionId);

        if (!$capacity) {
            $pdo->rollBack();
            exit("Auction unavailable.");
        }

        // Recheck available seats
        $reservedSeats = getReservedSeats($pdo, $auctionId);

        $availableSeats = getAvailableSeats(
            $capacity['attendanceCapacity'],
            $reservedSeats
        );

        if ($numberOfSeats > $availableSeats) {
            $pdo->rollBack();
            exit("Not enough seats available.");
        }

        // Create customer
        $clientId = createBookingClient(
            $pdo,
            $clientTitle,
            $clientFirstName,
            $clientLastName
        );

        // Save contact details
        saveBookingContact($pdo, $clientId, $email);

        // Create booking
        createBooking($pdo, $clientId, $auctionId, $numberOfSeats, $catalogueBool);

        // Save database changes
        $pdo->commit();

        header("Location: /templates/customer/booking.html.php?id=$auctionId&success=1");
        exit;

    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        exit("Unable to complete booking.");
    }
}