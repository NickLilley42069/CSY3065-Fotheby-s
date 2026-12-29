<?php
require_once __DIR__ . "/includes/templateHelper.php";

startTemplate();
?>



<section class="contactPage" contactPageTitle">
    <h1 id="contactPageTitle">Contact us</h1>

    <form class="contactForm" method="POST">
        <label for="contactName">Name</label>
        <input id="contactName" name="name" type="text" required>

        <label for="contactEmail">Email</label>
        <input id="contactEmail" name="email" type="email" required>

        <label for="contactMessage">Message</label>
        <textarea id="contactMessage" name="message" required></textarea>

        <button type="submit">Submit</button>
    </form>
</section>

<?php
endTemplate("Contact Us");
?>
