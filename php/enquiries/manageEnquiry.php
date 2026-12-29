<?php

require_once __DIR__ . '/../auth/requireAdmin.php';
require_once __DIR__ . '/../../database/dbConnect.php';
require_once __DIR__ . '/../functions/enquiry.php';

// Retrieve all seller enquiries
$enquiries = getEnquiries($pdo);