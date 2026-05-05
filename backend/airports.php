<?php
include __DIR__ . "/config.php";

header('Content-Type: application/json');

$result = $conn->query("SELECT id, name, code FROM airports");

$data = [];

if($result){
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }
}

echo json_encode($data);