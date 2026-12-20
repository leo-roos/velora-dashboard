<?php
require __DIR__ . "/../config.php";
require __DIR__ . "/../functions.php";

session_start();

if (!isset($_SESSION['discord_data'])) {
    header("Location: " . BASE_URL . "/login");
}

$splittedString = explode("/", parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if (!isset($splittedString[4])) {
    header("Location: " . BASE_URL . "/?page=logbook");
    exit();
}

$actionType = filter_var($splittedString[3], FILTER_SANITIZE_STRING);
$actionId = intval(filter_var($splittedString[4], FILTER_SANITIZE_NUMBER_INT));

if (!isset($actionType) || !isset($actionId) || empty($actionId) || $actionId == 0) {
    header("Location: " . BASE_URL . "/?page=logbook");
    exit();
}

include __DIR__ . "/../includes/head.php";
include __DIR__ . "/../config.nav.php";

