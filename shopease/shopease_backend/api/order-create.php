<?php
header("Content-Type: application/json");
session_start();
require "../config/database.php";
if(empty($_SESSION["user_id"])){http_response_code(401);echo json_encode(["success"=>false,"message"=>"Login required"]);exit;}
$data=json_decode(file_get_contents("php://input"),true) ?: $_POST;
$items=$data["items"]??[];
$payment=$data["payment_method"]??"Cash on Delivery";
$name=trim($data["name"]??"");$email=trim($data["email"]??"");$phone=trim($data["phone"]??"");
$address=trim($data["address"]??"");$city=trim($data["city"]??"");$state=trim($data["state"]??"");$pincode=trim($data["pincode"]??"");
if(!$items || !$name || !$email || !$address){http_response_code(422);echo json_encode(["success"=>false,"message"=>"Incomplete checkout"]);exit;}

try{
 $pdo->beginTransaction();
 $total=0;$clean=[];
 foreach($items as $it){
   $id=(int)($it["id"]??0);$qty=max(1,(int)($it["quantity"]??$it["qty"]??1));
   $s=$pdo->prepare("SELECT id,name,price,stock FROM products WHERE id=? FOR UPDATE");$s->execute([$id]);$p=$s->fetch();
   if(!$p || $p["stock"]<$qty) throw new Exception("Product unavailable");
   $total += $p["price"]*$qty;$clean[]=["id"=>$p["id"],"name"=>$p["name"],"price"=>$p["price"],"qty"=>$qty];
 }
 $discount=$total>=5000?round($total*.05):0;$delivery=$total>=999?0:99;$grand=$total-$discount+$delivery;
 $stmt=$pdo->prepare("INSERT INTO orders(user_id,order_number,total_amount,discount,delivery_charge,payment_method,status,shipping_name,email,phone,address,city,state,pincode) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
 $orderNo="SE".date("YmdHis").rand(100,999);
 $stmt->execute([$_SESSION["user_id"],$orderNo,$grand,$discount,$delivery,$payment,"Pending",$name,$email,$phone,$address,$city,$state,$pincode]);
 $orderId=$pdo->lastInsertId();
 foreach($clean as $x){
   $pdo->prepare("INSERT INTO order_items(order_id,product_id,product_name,price,quantity) VALUES(?,?,?,?,?)")->execute([$orderId,$x["id"],$x["name"],$x["price"],$x["qty"]]);
   $pdo->prepare("UPDATE products SET stock=stock-? WHERE id=?")->execute([$x["qty"],$x["id"]]);
 }
 $pdo->commit();
 echo json_encode(["success"=>true,"order_id"=>$orderNo,"total"=>$grand]);
}catch(Exception $e){if($pdo->inTransaction())$pdo->rollBack();http_response_code(400);echo json_encode(["success"=>false,"message"=>$e->getMessage()]);}
?>
