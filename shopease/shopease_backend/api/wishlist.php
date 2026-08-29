<?php
header("Content-Type: application/json");
session_start();
require "../config/database.php";
if(empty($_SESSION["user_id"])){http_response_code(401);echo json_encode(["success"=>false]);exit;}
$data=json_decode(file_get_contents("php://input"),true) ?: $_POST;
$product=(int)($data["product_id"]??0);
if($_SERVER["REQUEST_METHOD"]==="POST"){
 $pdo->prepare("INSERT IGNORE INTO wishlists(user_id,product_id) VALUES(?,?)")->execute([$_SESSION["user_id"],$product]);
}
if($_SERVER["REQUEST_METHOD"]==="DELETE"){
 $pdo->prepare("DELETE FROM wishlists WHERE user_id=? AND product_id=?")->execute([$_SESSION["user_id"],$product]);
}
$stmt=$pdo->prepare("SELECT p.* FROM wishlists w JOIN products p ON p.id=w.product_id WHERE w.user_id=? ORDER BY w.created_at DESC");
$stmt->execute([$_SESSION["user_id"]]);
echo json_encode(["success"=>true,"wishlist"=>$stmt->fetchAll()]);
?>
