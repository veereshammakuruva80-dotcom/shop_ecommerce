ShopEase - Phase 1 Frontend
============================

Technology:
HTML5, CSS3, JavaScript, PHP 8+, Bootstrap 5, XAMPP Apache.

IMPORTANT:
This is a frontend/demo version. It does NOT use MySQL, real PHP authentication,
real email reset, or a real payment gateway. Demo data is stored in browser localStorage.

RUN:
1. Install XAMPP and start Apache.
2. Copy the shopease folder into C:\xampp\htdocs\
3. Open:
   http://localhost/shopease/
4. Register a demo account.
5. Login using the registered email/password.
6. Test Shop -> Cart -> Checkout -> My Orders.

Notes:
- Product images use remote Unsplash image URLs, so internet is needed for those images.
- PHP is used as page wrappers/templates; application state is localStorage.
- Phase 2 can replace localStorage with PHP sessions + MySQL.
