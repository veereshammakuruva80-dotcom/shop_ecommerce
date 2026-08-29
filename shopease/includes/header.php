<?php
$pageTitle = $pageTitle ?? 'ShopEase';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle) ?> | ShopEase</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top border-bottom">
<div class="container">
<a class="navbar-brand fw-bold fs-3" href="index.php"><i class="bi bi-bag-heart-fill me-2"></i>ShopEase</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav me-auto mb-2 mb-lg-0">
<li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
<li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
<li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
<li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
</ul>
<div class="d-flex align-items-center gap-2">
<a class="btn btn-light position-relative" href="wishlist.php" title="Wishlist"><i class="bi bi-heart"></i><span id="wishlistCount" class="badge bg-danger count-badge">0</span></a>
<a class="btn btn-light position-relative" href="cart.php" title="Cart"><i class="bi bi-cart3"></i><span id="cartCount" class="badge bg-primary count-badge">0</span></a>
<div id="authNav"></div>
</div>
</div></div></nav>
<main>
