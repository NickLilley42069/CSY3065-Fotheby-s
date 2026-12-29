<?php

require_once __DIR__ . '/includes/templateHelper.php';
require_once __DIR__ . '/../../php/enquiries/viewEnquiry.php';

startTemplate();

?>

<a href="manageEnquiries.html.php">Back to Enquiries</a>

<h1>Enquiry #<?= (int)$enquiry['enquiryId'] ?></h1>

<!-- Seller Details -->

<section class="sellerDetails">

    <h2>Seller Details</h2>

    <p>
        First Name:
        <?= htmlspecialchars($enquiry['sellerFirstName']) ?>
    </p>

    <p>
        Last Name:
        <?= htmlspecialchars($enquiry['sellerLastName']) ?>
    </p>

    <p>
        Email:
        <?= htmlspecialchars($enquiry['email'] ?? 'Not provided') ?>
    </p>

    <p>
        Telephone:
        <?= htmlspecialchars($enquiry['phoneNumber'] ?? 'Not provided') ?>
    </p>

</section>

<!-- Item Details -->

<section class="itemDetails">

    <h2>Item Details</h2>

    <p>
        Item Name:
        <?= htmlspecialchars($enquiry['itemName']) ?>
    </p>

    <p>
        Artist:
        <?= htmlspecialchars($enquiry['artistName'] ?? 'Unknown') ?>
    </p>

    <p>
        Category:
        <?= htmlspecialchars($enquiry['categoryName']) ?>
    </p>

    <p>
        Description:
        <?= htmlspecialchars($enquiry['itemDescription'] ?? 'Not provided') ?>
    </p>

    <p>
        Provenance:
        <?= htmlspecialchars($enquiry['itemProvenance'] ?? 'Not provided') ?>
    </p>

    <p>
        Estimated Value:
        <?= $enquiry['estimatedValue'] !== null
            ? '£' . number_format($enquiry['estimatedValue'], 2)
            : 'Not provided' ?>
    </p>

</section>

<!-- Enquiry Details -->

<section class="enquiryDetails">

    <h2>Enquiry Details</h2>

    <p>
        Submission Date:
        <?= htmlspecialchars($enquiry['submissionDate']) ?>
    </p>

    <p>
        Current Status:
        <?= htmlspecialchars($enquiry['enquiryStatus']) ?>
    </p>

</section>

<!-- Respond to Enquiry -->

<section class="respondToEnquiry">

    <h2>Respond to Enquiry</h2>

    <form method="POST"
          action="?id=<?= (int)$enquiry['enquiryId'] ?>">

        <label for="enquiryStatus">Enquiry Decision</label>

        <select name="enquiryStatus"
                id="enquiryStatus"
                onchange="toggleMeetingFields()"
                required>

            <option value="">Select Decision</option>

            <option value="Valuation Invited">
                Invite to Valuation Meeting
            </option>

            <option value="Rejected">
                Reject Enquiry
            </option>

        </select>

        <!-- Valuation Meeting Details -->

        <div id="meetingFields" hidden>

            <h3>Valuation Meeting Details</h3>

            <label for="meetingDate">Meeting Date</label>

            <input
                type="date"
                name="meetingDate"
                id="meetingDate"
                min="<?= date('Y-m-d') ?>"
            >

            <label for="meetingTime">Meeting Time</label>

            <input
                type="time"
                name="meetingTime"
                id="meetingTime"
            >

            <label for="meetingLocation">Meeting Location</label>

            <input
                type="text"
                name="meetingLocation"
                id="meetingLocation"
                maxlength="255"
            >

        </div>

        <label for="responseMessage">Response Message</label>

        <textarea
            name="responseMessage"
            id="responseMessage"
            rows="6"
            required
        ></textarea>

        <button type="submit"
                name="submitResponse"
                value="1">

            Submit Response

        </button>

    </form>

</section>

<script>

function toggleMeetingFields() {

    const decision =
        document.getElementById("enquiryStatus").value;

    const meetingFields =
        document.getElementById("meetingFields");

    const isValuation = decision === "Valuation Invited";

    meetingFields.hidden = !isValuation;

    meetingFields.querySelectorAll("input").forEach(input => {
        input.required = isValuation;
        input.disabled = !isValuation;
    });

}

toggleMeetingFields();

</script>

<?php endTemplate("View Enquiry"); ?>
