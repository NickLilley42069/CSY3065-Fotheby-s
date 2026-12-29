<?php

require_once __DIR__ . '/../auth/requireAdmin.php';
require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/../functions/id.php';
require_once __DIR__ . '/../functions/bookingFunctions.php';

// Retrieve auction ID
$auctionId = getId('id');

// Retrieve auction details
$auction = getAdminBookingAuction($pdo, $auctionId);

if (!$auction) {
    exit("Auction not found.");
}

// Cancel an existing booking
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['cancelBooking'])) {

    $bookingId = getPostId('bookingId');

    try {

        $pdo->beginTransaction();

        // Lock auction
        $lockedAuction = lockBookingAuction($pdo, $auctionId);

        if (!$lockedAuction) {
            $pdo->rollBack();
            exit("Auction not found.");
        }

        // Cancel booking
        $cancelled = cancelBooking($pdo, $bookingId, $auctionId);

        if ($cancelled !== 1) {
            $pdo->rollBack();
            exit("Booking unavailable.");
        }

        // Save changes
        $pdo->commit();

        header("Location: ?id=" . $auctionId);
        exit;

    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        exit("Unable to cancel booking.");
    }
}

// Retrieve customer bookings
$bookings = getAuctionBookings($pdo, $auctionId);

// Calculate attendance and remaining capacity
$totalCapacity = $auction['attendanceCapacity'];
$reservedSeats = getReservedSeats($pdo, $auctionId);
$availableSeats = getAvailableSeats($totalCapacity, $reservedSeats);