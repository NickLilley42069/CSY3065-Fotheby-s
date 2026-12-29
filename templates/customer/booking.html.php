<?php
require_once __DIR__ . "/includes/templateHelper.php";
require_once __DIR__ . "/../../php/booking/configBooking.php";

startTemplate();
?>

<h1>Book Auction Attendance</h1>

<?php if (isset($_GET['success']) && $_GET['success'] === '1'): ?>

    <p class="successMessage">
        Your attendance booking has been confirmed.
    </p>

<?php endif; ?>

<section class="bookingDetails">

    <h2><?= htmlspecialchars($auction['auctionName']) ?></h2>

    <p>Location: <?= htmlspecialchars($auction['branchName']) ?></p>

    <p>Date: <?= htmlspecialchars($auction['auctionDate']) ?></p>

    <p>Session: <?= htmlspecialchars($auction['sessionName']) ?></p>

    <p>Time: <?= htmlspecialchars($auction['startTime']) ?>
        - <?= htmlspecialchars($auction['endTime']) ?></p>

    <p>Available Seats: <?= $availableSeats ?></p>
</section>

<section class="bookingForm">

    <h2>Attendance Booking</h2>

    <?php if ($availableSeats > 0): ?>

        <form action="booking.html.php?id=<?= $auctionId ?>" method="post">

            <label for="clientTitle">Title</label>
            <select id="clientTitle" name="clientTitle" required>
                <option value="">Select Title</option>
                <option value="Mr">Mr</option>
                <option value="Mrs">Mrs</option>
                <option value="Miss">Miss</option>
                <option value="Ms">Ms</option>
                <option value="Mx">Mx</option>
                <option value="Dr">Dr</option>
                <option value="Prof">Prof</option>
            </select>

            <label for="clientFirstName">First Name</label>
            <input type="text"
                   id="clientFirstName"
                   name="clientFirstName"
                   required>

            <label for="clientLastName">Last Name</label>
            <input type="text" id="clientLastName" name="clientLastName" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required>

            <label for="numberOfSeats">Number of Seats</label>
            <input type="number" id="numberOfSeats" name="numberOfSeats" min="1" max="<?= $availableSeats ?>" value="1" required>

            <label>Would you like to receive a digital catalogue?</label>
            <input type="radio" id="catalogueYes"
                name="catalogueBool" value="1" required>
            <label for="catalogueYes">Yes</label>

            <input type="radio" id="catalogueNo"
                name="catalogueBool" value="0" required>
            <label for="catalogueNo">No</label>

            <button type="submit">Confirm Booking</button>

        </form>

    <?php else: ?>

        <p>This auction is fully booked.</p>

    <?php endif; ?>

    <a href="catalogue.html.php?id=<?= $auctionId ?>">
        Back to Catalogue
    </a>

</section>

<?php
endTemplate("Book Attendance");
?>
