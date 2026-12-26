<?php
require_once __DIR__ . '/../../database/dbConnect.php';

// Retrieve auction ID
$auctionId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$auctionId || $auctionId < 1) {
    exit("Invalid auction ID.");
}

// Retrieve auction details and branch capacity
$sql = "SELECT
            Auction.*,
            Branch.branchName,
            Branch.attendanceCapacity,
            SessionType.sessionName,
            SessionType.startTime,
            SessionType.endTime
        FROM Auction
        INNER JOIN Branch
            ON Auction.branchId = Branch.branchId
        INNER JOIN SessionType
            ON Auction.sessionTypeId = SessionType.sessionTypeId
        WHERE Auction.auctionId = ?
        AND Auction.auctionStatus = 'Published'
        AND Auction.auctionDate >= CURRENT_DATE";

$stmt = $pdo->prepare($sql);
$stmt->execute([$auctionId]);
$auction = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$auction) {
    exit("Auction is not available for booking.");
}

// Calculate the number of reserved seats
$sql = "SELECT COALESCE(SUM(numberOfSeats), 0)
        FROM Booking
        WHERE auctionId = ?
        AND bookingStatus = 'Confirmed'";

$stmt = $pdo->prepare($sql);
$stmt->execute([$auctionId]);

$reservedSeats = (int) $stmt->fetchColumn();

// Calculate remaining capacity
$totalCapacity = (int) $auction['attendanceCapacity'];
$availableSeats = max(0, $totalCapacity - $reservedSeats);

// Process booking submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $clientTitle = trim($_POST['clientTitle'] ?? '');
    $clientFirstName = trim($_POST['clientFirstName'] ?? '');
    $clientLastName = trim($_POST['clientLastName'] ?? '');
    $email = trim($_POST['email'] ?? '');

    $numberOfSeats = filter_input(
        INPUT_POST,
        'numberOfSeats',
        FILTER_VALIDATE_INT
    );

    // Validate customer details
    if (
        empty($clientTitle) ||
        empty($clientFirstName) ||
        empty($clientLastName) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        exit("Please provide valid customer details.");
    }

    // Validate seat quantity
    if (!$numberOfSeats || $numberOfSeats < 1) {
        exit("Invalid number of seats.");
    }

    try {

        $pdo->beginTransaction();

        // Lock auction and retrieve current capacity
        $sql = "SELECT Branch.attendanceCapacity
                FROM Auction
                INNER JOIN Branch
                    ON Auction.branchId = Branch.branchId
                WHERE Auction.auctionId = ?
                AND Auction.auctionStatus = 'Published'
                AND Auction.auctionDate >= CURRENT_DATE
                FOR UPDATE";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$auctionId]);
        $capacity = $stmt->fetchColumn();

        if ($capacity === false) {
            throw new RuntimeException("Auction unavailable.");
        }

        // Recheck reserved seats
        $sql = "SELECT COALESCE(SUM(numberOfSeats), 0)
                FROM Booking
                WHERE auctionId = ?
                AND bookingStatus = 'Confirmed'";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$auctionId]);

        $reservedSeats = (int) $stmt->fetchColumn();
        $availableSeats = (int) $capacity - $reservedSeats;

        if ($numberOfSeats > $availableSeats) {
            $pdo->rollBack();
            exit("Not enough seats available.");
        }

        // Insert customer
        $sql = "INSERT INTO Client (
                    clientTitle,
                    clientFirstName,
                    clientLastName
                ) VALUES (?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $clientTitle,
            $clientFirstName,
            $clientLastName
        ]);

        $clientId = $pdo->lastInsertId();

        // Insert customer contact details
        $sql = "INSERT INTO ContactType (
                    clientId,
                    email
                ) VALUES (?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $clientId,
            $email
        ]);

        // Insert booking
        $sql = "INSERT INTO Booking (
                    clientId,
                    auctionId,
                    numberOfSeats,
                    bookingStatus
                ) VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $clientId,
            $auctionId,
            $numberOfSeats,
            'Confirmed'
        ]);

        $pdo->commit();

        header("Location: /templates/customer/booking.html.php?id="
            . $auctionId . "&success=1");

        exit;

    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log($e->getMessage());

        exit("Unable to complete booking.");
    }
}