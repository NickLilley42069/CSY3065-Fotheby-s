<?php

require_once __DIR__ . "/includes/templateHelper.php";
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

            <h3>Booking #<?= (int)$booking['bookingId'] ?></h3>

            <p>
                Customer:
                <?= htmlspecialchars($booking['clientTitle'] ?? '') ?>
                <?= htmlspecialchars($booking['clientFirstName']) ?>
                <?= htmlspecialchars($booking['clientLastName']) ?>
            </p>
            <p>
                Requested Catalogue:
                <?= (int)$booking['catalogueBool'] === 1 ? 'Yes' : 'No' ?>
            </p>
            <p>
                Email:
                <?= htmlspecialchars($booking['email'] ?? 'Not provided') ?>
            </p>

            <p>
                Booking Date:
                <?= htmlspecialchars($booking['bookingDate']) ?>
            </p>

            <p>
                Seats:
                <?= (int)$booking['numberOfSeats'] ?>
            </p>

            <p>
                Status:
                <?= htmlspecialchars($booking['bookingStatus']) ?>
            </p>

            <?php if ($booking['bookingStatus'] === 'Confirmed'): ?>

                <form method="POST"
                      action="?id=<?= (int)$auctionId ?>"
                      onsubmit="return confirm('Cancel this booking?');">

                    <input
                        type="hidden"
                        name="bookingId"
                        value="<?= (int)$booking['bookingId'] ?>"
                    >

                    <button
                        type="submit"
                        name="cancelBooking"
                        value="1"
                    >
                        Cancel Booking
                    </button>

                </form>

            <?php endif; ?>

        </div>

    <?php endforeach; ?>

</section>

<a href="auction.html.php?id=<?= (int)$auctionId ?>">
    Back to Auction
</a>

<?php endTemplate("Auction Bookings"); ?>
