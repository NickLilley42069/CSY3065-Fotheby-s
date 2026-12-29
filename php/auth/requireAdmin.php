<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['adminId'])) {

    header("Location: /templates/login.html.php");
    exit;
}