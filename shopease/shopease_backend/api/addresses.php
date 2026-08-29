<?php
header("Content-Type: application/json");
session_start();
require "../config/database.php";
if(empty($_SESSION["user_id"])){http_response_code(401);echo json_encode(["success"=>false]);exit;}
if($_SERVER["REQUEST_METHOD"]==="POST"){
 $d=json_decode(file_get_contents("php://input"),true) ?: $_POST;
 $pdo->prepare("INSERT INTO addresses(user_id,full_name,phone,address,city,state,pincode,is_default) VALUES(?,?,?,?,?,?,?,?)")
 ->execute([$_SESSION["user_id"],$d["full_name"],$d["phone"],$d["address"],$d["city"],$d["state"],$d["pincode"],0]);
}
if($_SERVER["REQUEST_METHOD"]==="DELETE"){
 $id=(int)($_GET["id"]??0);$pdo->prepare("DELETE FROM addresses WHERE id=? AND user_id=?")->execute([$id,$_SESSION["user_id"]]);
}
$stmt=$pdo->prepare("SELECT * FROM addresses WHERE user_id=? ORDER BY is_default DESC,id DESC");$stmt->execute([$_SESSION["user_id"]]);
echo json_encode(["success"=>true,"addresses"=>$stmt->fetchAll()]);
?>
