<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: *");
if ($_SERVER['REQUEST_METHOD'] === "OPTIONS") {
    exit(0);
}
if (isset($_FILES['video'])) {
    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $uploadFile = $uploadDir . basename($_FILES["video"]["name"]);
    if (move_uploaded_file($_FILES["video"]["tmp_name"], $uploadFile)) {
        echo json_encode([
            "status" => "success",
            "message" => "File uploaded successfully."
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "File upload failed."
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "No video uploaded"
    ]);
}
