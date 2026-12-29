<?php

session_start();

$_SESSION = [];
session_destroy();

header("Location: /templates/login.html.php");
exit;