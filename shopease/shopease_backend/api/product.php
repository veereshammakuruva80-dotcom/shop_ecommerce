<?php
header("Content-Type: application/json");
require "../config/database.php";
$id=(int)($_GET["id"]??0);
$stmt=$pdo->prepare("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.id=?");
$stmt->execute([$id]);
$p=$stmt->fetch();
echo json_encode(["success"=>!!$p,"product"=>$p]);
?>
