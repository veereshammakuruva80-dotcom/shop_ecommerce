<?php
header("Content-Type: application/json");
session_start();
require "../config/database.php";
if(empty($_SESSION["user_id"])){http_response_code(401);echo json_encode(["success"=>false]);exit;}
$data=json_decode(file_get_contents("php://input"),true) ?: $_POST;
$name=trim($data["name"]??"");$email=trim($data["email"]??"");$phone=trim($data["phone"]??"");
if(!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)){http_response_code(422);echo json_encode(["success"=>false,"message"=>"Invalid profile"]);exit;}
$stmt=$pdo->prepare("UPDATE users SET name=?,email=?,phone=? WHERE id=?");
$stmt->execute([$name,$email,$phone,$_SESSION["user_id"]]);
echo json_encode(["success"=>true,"message"=>"Profile updated"]);
?>
