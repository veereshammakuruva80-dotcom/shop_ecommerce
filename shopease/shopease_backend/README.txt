ShopEase Backend - Phase 2 Starter
===================================

1. Copy these backend files into your existing:
   C:\xampp\htdocs\shopease\

2. Start Apache and MySQL in XAMPP.

3. Open phpMyAdmin:
   http://localhost/phpmyadmin/

4. Create/import database:
   database/shopease.sql

5. Check config/database.php:
   host=localhost
   database=shopease_db
   user=root
   password=

6. API examples:
   http://localhost/shopease/api/products.php
   http://localhost/shopease/api/product.php?id=1
   http://localhost/shopease/api/me.php

IMPORTANT:
The existing Phase 1 pages still use localStorage. These backend files provide the
PHP + MySQL foundation. The next integration step is changing assets/js/auth.js,
cart.js, wishlist.js, account.js and checkout code to call these APIs instead of
localStorage.
