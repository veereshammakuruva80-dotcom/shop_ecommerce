<?php
header("Content-Type: application/json");
session_start();
require "../config/database.php";
if(empty($_SESSION["user_id"])){ echo json_encode(["success"=>false,"user"=>null]); exit; }
$stmt=$pdo->prepare("SELECT id,name,email,phone,profile_image FROM users WHERE id=?");
$stmt->execute([$_SESSION["user_id"]]);
echo json_encode(["success"=>true,"user"=>$stmt->fetch()]);
?>
