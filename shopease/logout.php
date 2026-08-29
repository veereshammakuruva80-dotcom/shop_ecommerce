<?php $pageTitle="Logout"; include "includes/header.php"; ?>

<section class="auth-wrap"><div class="auth-card text-center"><i class="bi bi-box-arrow-right display-3 text-primary"></i><h2 class="mt-3">Logging out...</h2><p class="text-muted">Your demo session is being cleared.</p></div></section><script>localStorage.removeItem("shopEaseUser");setTimeout(()=>location.href="login.php",700)</script>

<?php include "includes/footer.php"; ?>