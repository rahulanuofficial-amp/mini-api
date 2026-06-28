<?php
header('Content-Type: application/json');
date_default_timezone_set("Asia/Kolkata");

try {

    if (isset($_GET['name']) && !empty($_GET['name'])) {
        $name = htmlspecialchars(trim($_GET['name']));
    } else {
        $name = "Guest";
    }

    $message = "Welcome $name! Explore Mobile Products Dashboard.";

    echo json_encode([
        "status" => true,
        "message" => $message,
        "time" => date("d M Y | h:i:s A"),
        "api_status" => "Active"
    ], JSON_PRETTY_PRINT);

} catch (Exception $e) {

    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}
?>