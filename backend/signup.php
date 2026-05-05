<?php
include "config.php";

// ✅ READ JSON (IMPORTANT FIX)
$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'] ?? '';
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

if(!$name || !$email || !$password){
    echo "All fields required";
    exit;
}

// ✅ CHECK DUPLICATE EMAIL
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$res = $check->get_result();

if($res->num_rows > 0){
    echo "Email already exists";
    exit;
}

// ✅ HASH PASSWORD
$hashed = password_hash($password, PASSWORD_DEFAULT);

// ✅ INSERT USER
$stmt = $conn->prepare("
    INSERT INTO users (name, email, password)
    VALUES (?, ?, ?)
");

$stmt->bind_param("sss", $name, $email, $hashed);

if($stmt->execute()){
    echo "success";
} else {
    echo "Error creating account";
}
?>