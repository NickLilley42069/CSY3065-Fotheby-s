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

// Retrieve customer bookings
$sql = "SELECT
            Booking.*,
            Client.clientTitle,
            Client.clientLastName
        FROM Booking
        INNER JOIN Client
            ON Booking.clientId = Client.clientId
        WHERE Booking.auctionId = ?
        ORDER BY Booking.bookingDate DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$auctionId]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate attendance
$totalCapacity = (int) $auction['attendanceCapacity'];
$reservedSeats = 0;

foreach ($bookings as $booking) {
    if ($booking['bookingStatus'] === 'Confirmed') {
        $reservedSeats += (int) $booking['numberOfSeats'];
    }
}

$availableSeats = max(0, $totalCapacity - $reservedSeats);