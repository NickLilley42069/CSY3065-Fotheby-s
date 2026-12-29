<?php

require_once __DIR__ . '/../../database/dbConnect.php';

// Retrieve auction ID
$auctionId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$auctionId || $auctionId < 1) {
    exit("Invalid auction ID.");
}

// Retrieve auction details and capacity
$sql = "SELECT
            Auction.*,
            Branch.branchName,
            Branch.attendanceCapacity
        FROM Auction
        INNER JOIN Branch
            ON Auction.branchId = Branch.branchId
        WHERE Auction.auctionId = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$auctionId]);

$auction = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$auction) {
    exit("Auction not found.");
}

// Cancel an existing booking
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['cancelBooking'])) {

    $bookingId = filter_input(
        INPUT_POST,
        'bookingId',
        FILTER_VALIDATE_INT
    );

    if (!$bookingId || $bookingId < 1) {
        exit("Invalid booking ID.");
    }

    try {

        $pdo->beginTransaction();

        // Lock auction to coordinate capacity changes
        $sql = "SELECT auctionId
                FROM Auction
                WHERE auctionId = ?
                FOR UPDATE";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$auctionId]);

        if ($stmt->fetchColumn() === false) {
            throw new RuntimeException("Auction not found.");
        }

        // Cancel booking without deleting its record
        $sql = "UPDATE Booking
                SET bookingStatus = 'Cancelled'
                WHERE bookingId = ?
                AND auctionId = ?
                AND bookingStatus = 'Confirmed'";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $bookingId,
            $auctionId
        ]);

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException("Booking unavailable.");
        }

        $pdo->commit();

        header("Location: ?id=" . $auctionId);
        exit;

    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log($e->getMessage());

        exit("Unable to cancel booking.");
    }
}

// Retrieve customer bookings
$sql = "SELECT
            Booking.*,
            Client.clientTitle,
            Client.clientFirstName,
            Client.clientLastName,
            (
                SELECT email
                FROM ContactType
                WHERE ContactType.clientId = Client.clientId
                AND email IS NOT NULL
                ORDER BY email
                LIMIT 1
            ) AS email
        FROM Booking
        INNER JOIN Client
            ON Booking.clientId = Client.clientId
        WHERE Booking.auctionId = ?
        ORDER BY Booking.bookingDate DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$auctionId]);

$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate attendance
$totalCapacity = (int)$auction['attendanceCapacity'];
$reservedSeats = 0;

foreach ($bookings as $booking) {

    if ($booking['bookingStatus'] === 'Confirmed') {

        $reservedSeats += (int)$booking['numberOfSeats'];

    }
}

// Calculate remaining capacity
$availableSeats = max(0, $totalCapacity - $reservedSeats);