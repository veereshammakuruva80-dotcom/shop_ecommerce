<?php $pageTitle="Change Password"; include "includes/header.php"; ?>

<section class="auth-wrap"><div class="auth-card"><h2>Change Password</h2><p class="text-muted">Demo-only password change.</p><form onsubmit="event.preventDefault();toast('Password changed successfully!')"><input type="password" class="form-control mb-3" placeholder="Current Password" required><input type="password" class="form-control mb-3" placeholder="New Password" minlength="6" required><input type="password" class="form-control mb-3" placeholder="Confirm New Password" minlength="6" required><button class="btn btn-primary w-100">Change Password</button></form></div></section>

<?php include "includes/footer.php"; ?>