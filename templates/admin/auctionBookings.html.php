<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . "/../../php/booking/configBooking.php";
require_once __DIR__ . "/../../php/booking/manageBooking.php";

startTemplate();
?>

<h1>Auction Bookings</h1>

<h2><?= htmlspecialchars($auction['auctionName']) ?></h2>

<section class="attendanceOverview">

    <p>Total Capacity: <?= $totalCapacity ?></p>
    <p>Reserved Seats: <?= $reservedSeats ?></p>
    <p>Available Seats: <?= $availableSeats ?></p>
    <p>Total Bookings: <?= count($bookings) ?></p>

</section>

<section class="auctionBookings">

    <h2>Customer Reservations</h2>

    <?php if (empty($bookings)): ?>
        <p>No bookings have been made for this auction.</p>
    <?php endif; ?>

    <?php foreach ($bookings as $booking): ?>

        <div class="bookingCard">

            <h3>Booking #<?= $booking['bookingId'] ?></h3>

            <p>Customer:
                <td>
                    <?= htmlspecialchars($booking['clientTitle'] ?? '') ?>
                    <?= htmlspecialchars($booking['clientLastName']) ?>
                </td>
            </p>

            <p>Seats: <?= $booking['numberOfSeats'] ?></p>

            <p>Status: <?= htmlspecialchars($booking['bookingStatus']) ?></p>

        </div>

    <?php endforeach; ?>

</section>

<a href="auction.html.php?id=<?= $auctionId ?>">
    Back to Auction
</a>

<?php
endTemplate("Auction Bookings");
?>