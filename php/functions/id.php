<?php

// Retrieves an ID from the URL
function getId($name) {

    if (!isset($_GET[$name])) {
        exit("Missing ID.");
    }

    $id = (int)$_GET[$name];

    if ($id < 1) {
        exit("Invalid ID.");
    }

    return $id;
}

// Retrieves an ID from a submitted form
function getPostId($name) {

    if (!isset($_POST[$name])) {
        exit("Missing ID.");
    }

    $id = $_POST[$name];

    if (!ctype_digit($id) || (int)$id < 1) {
        exit("Invalid ID.");
    }

    return (int)$id;
}

// Retrieves a value from a submitted form
function getPostValue($name) {

    if (isset($_POST[$name])) {
        return $_POST[$name];
    }

    return '';
}

function checkAction($action) {

    return getPostValue('action') === $action;
}