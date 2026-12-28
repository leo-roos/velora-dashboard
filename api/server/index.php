<?php
$isFromServer = $_SERVER['REMOTE_ADDR'] === $_SERVER['SERVER_ADDR'] || $_SERVER['REMOTE_ADDR'] === '127.0.0.1' || $_SERVER['REMOTE_ADDR'] === '::1';
if (!$isFromServer) {
    session_start();
    if (!isset($_SESSION['discord_data'])) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(["error" => "Unauthorized", "message" => "Du måste vara inloggad."]);
        exit();
    }
}

$cacheFile = __DIR__ . "/../../storage/cache/serverData.json";

if (file_exists($cacheFile)) {
    $cacheData = file_get_contents($cacheFile);
}

if (isset($cacheData)) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(200);
    echo $cacheData;
    exit();
}
?>