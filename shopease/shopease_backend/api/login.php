<?php
header("Content-Type: application/json");
session_start();
require "../config/database.php";

$data=json_decode(file_get_contents("php://input"),true) ?: $_POST;
$email=trim($data["email"]??"");
$password=$data["password"]??"";

$stmt=$pdo->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
$stmt->execute([$email]);
$user=$stmt->fetch();

if(!$user || !password_verify($password,$user["password"])){
    http_response_code(401);
    echo json_encode(["success"=>false,"message"=>"Invalid email or password"]);
    exit;
}

$_SESSION["user_id"]=$user["id"];
unset($user["password"]);
echo json_encode(["success"=>true,"user"=>$user]);
?>
