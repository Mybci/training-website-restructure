<?php
require 'db.php';
$message = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $stmt = $conn->prepare('SELECT id FROM users WHERE email=? LIMIT 1');
    $stmt->bind_param('s',$email); $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows === 1) {
        $row = $res->fetch_assoc();
        $token = bin2hex(random_bytes(16));
        $expires = date('Y-m-d H:i:s', time() + 3600);
        $upd = $conn->prepare('UPDATE users SET reset_token=?, reset_expires=? WHERE id=?');
        $upd->bind_param('ssi', $token, $expires, $row['id']); $upd->execute();
        $reset_link = (isset($_SERVER['HTTPS'])? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) . '/reset.php?token=' . $token;
        $message = 'Password reset link (for local testing): <br><a href="' . $reset_link . '">' . $reset_link . '</a>';
    } else {
        $error = 'If that email exists we have sent a reset link.';
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Forgot Password</title><link rel="stylesheet" href="style.css"></head><body>
<div class="header"><h1>Online Computer Classes</h1></div>
<div class="auth-wrap">
  <div class="card">
    <h2>Forgot Password</h2>
    <p class="sub">Enter your email to receive a reset link.</p>
    <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
    <?php if ($message): ?><div class="notice"><?php echo $message; ?></div><?php endif; ?>
    <form method="post">
      <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
      <button type="submit">Send reset link</button>
    </form>
    <p class="small mt-2"><a href="index.php">Back to login</a></p>
  </div>
</div>
</body></html>
