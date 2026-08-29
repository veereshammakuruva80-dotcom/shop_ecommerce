<?php
header("Content-Type: application/json");
session_start();
require "../config/database.php";

$data = json_decode(file_get_contents("php://input"), true) ?: $_POST;
$name = trim($data["name"] ?? "");
$email = trim($data["email"] ?? "");
$phone = trim($data["phone"] ?? "");
$password = $data["password"] ?? "";

if (!$name || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<6) {
    http_response_code(422);
    echo json_encode(["success"=>false,"message"=>"Invalid registration data"]);
    exit;
}

$stmt=$pdo->prepare("SELECT id FROM users WHERE email=?");
$stmt->execute([$email]);
if($stmt->fetch()){
    http_response_code(409);
    echo json_encode(["success"=>false,"message"=>"Email already registered"]);
    exit;
}

$hash=password_hash($password,PASSWORD_DEFAULT);
$stmt=$pdo->prepare("INSERT INTO users(name,email,phone,password) VALUES(?,?,?,?)");
$stmt->execute([$name,$email,$phone,$hash]);
echo json_encode(["success"=>true,"message"=>"Registration successful"]);
?>
