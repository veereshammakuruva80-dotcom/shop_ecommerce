<?php $pageTitle="Forgot Password"; include "includes/header.php"; ?>

<section class="auth-wrap"><div class="auth-card"><h2>Forgot Password?</h2><p class="text-muted">Enter your email to receive a demo reset confirmation.</p><form onsubmit="event.preventDefault();toast('Password reset link has been sent to your email.');this.reset()"><input type="email" class="form-control mb-3" placeholder="Email Address" required><button class="btn btn-primary w-100">Send Reset Link</button></form><p class="text-center mt-3"><a href="login.php">Back to Login</a></p></div></section>

<?php include "includes/footer.php"; ?>