<?php

// Retrieve an available auction
function getBookingAuction($pdo, $auctionId) {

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

    return $stmt->fetch();
}

// Calculate reserved seats
function getReservedSeats($pdo, $auctionId) {

    $sql = "SELECT COALESCE(SUM(numberOfSeats), 0) AS reservedSeats
            FROM Booking
            WHERE auctionId = ?
            AND bookingStatus = 'Confirmed'";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$auctionId]);
    $result = $stmt->fetch();

    return $result['reservedSeats'];
}

// Calculate available seats
function getAvailableSeats($totalCapacity, $reservedSeats) {

    $availableSeats = $totalCapacity - $reservedSeats;

    if ($availableSeats < 0) {
        $availableSeats = 0;
    }

    return $availableSeats;
}

// Lock auction and retrieve capacity
function lockAuctionCapacity($pdo, $auctionId) {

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

    return $stmt->fetch();
}

// Create customer
function createBookingClient($pdo, $clientTitle, $clientFirstName, $clientLastName) {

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

    return $pdo->lastInsertId();
}

// Save customer contact details
function saveBookingContact($pdo, $clientId, $email) {

    $sql = "INSERT INTO ContactType (
                clientId,
                email
            ) VALUES (?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$clientId, $email]);
}

// Create booking
function createBooking($pdo, $clientId, $auctionId, $numberOfSeats) {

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
}

// Retrieve auction details for administrators
function getAdminBookingAuction($pdo, $auctionId) {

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

    return $stmt->fetch();
}

// Lock auction during booking cancellation
function lockBookingAuction($pdo, $auctionId) {

    $sql = "SELECT auctionId
            FROM Auction
            WHERE auctionId = ?
            FOR UPDATE";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$auctionId]);

    return $stmt->fetch();
}

// Cancel an existing booking
function cancelBooking($pdo, $bookingId, $auctionId) {

    $sql = "UPDATE Booking
            SET bookingStatus = 'Cancelled'
            WHERE bookingId = ?
            AND auctionId = ?
            AND bookingStatus = 'Confirmed'";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$bookingId, $auctionId]);

    return $stmt->rowCount();
}

// Retrieve customer bookings
function getAuctionBookings($pdo, $auctionId) {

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

    return $stmt->fetchAll();
}