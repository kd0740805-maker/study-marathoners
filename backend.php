<?php
// backend.php
$data = json_decode(file_get_contents("php://input"), true);

if(!$data || !isset($data['name']) || !isset($data['mark'])){
    echo "Invalid data"; exit;
}

$file = "results.json";

// Create file if not exists
if(!file_exists($file)){
    file_put_contents($file, json_encode([]));
}

// Load existing results
$results = json_decode(file_get_contents($file), true);

// Append new result
$results[] = [
    "name" => $data["name"],
    "mark" => $data["mark"],
    "time" => $data["time"]
];

// Save back to JSON
file_put_contents($file, json_encode($results, JSON_PRETTY_PRINT));

echo "saved";
?>
