<?php
header("Content-Type: application/json");
session_start();
require "../config/database.php";
if(empty($_SESSION["user_id"])){http_response_code(401);echo json_encode(["success"=>false]);exit;}
$stmt=$pdo->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
$stmt->execute([$_SESSION["user_id"]]);
echo json_encode(["success"=>true,"orders"=>$stmt->fetchAll()]);
?>
