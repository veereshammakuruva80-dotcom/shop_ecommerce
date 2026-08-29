<?php
header("Content-Type: application/json");
require "../config/database.php";
$category=$_GET["category"]??"";
$search=$_GET["search"]??"";
$sql="SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE 1=1";
$params=[];
if($category!==""){ $sql.=" AND c.name=?"; $params[]=$category; }
if($search!==""){ $sql.=" AND (p.name LIKE ? OR p.description LIKE ?)"; $params[]="%$search%"; $params[]="%$search%"; }
$sql.=" ORDER BY p.created_at DESC";
$stmt=$pdo->prepare($sql);$stmt->execute($params);
echo json_encode(["success"=>true,"products"=>$stmt->fetchAll()]);
?>
