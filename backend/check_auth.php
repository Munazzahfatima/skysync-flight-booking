<?php
session_start();

header('Content-Type: application/json');

if(isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0){
    echo json_encode([
        "logged_in" => true
    ]);
} else {
    echo json_encode([
        "logged_in" => false
    ]);
}
?>