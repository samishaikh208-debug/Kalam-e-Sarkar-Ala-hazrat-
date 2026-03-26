<?php
// Browser ko batane ke liye ki ye JSON file hai
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Agar CORS error aaye to ye fix karega

$filename = 'storage.json';

// Agar POST request aaye toh data save karo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = file_get_contents('php://input');
    if ($json) {
        file_put_contents($filename, $json);
        echo json_encode(["status" => "success"]);
    }
    exit;
}

// Agar GET request aaye toh data dikhao
if (file_exists($filename)) {
    echo file_get_contents($filename);
} else {
    echo "[]";
}
?>
