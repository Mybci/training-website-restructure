<?php
require 'db.php';
$error = ''; $success = '';
$token = $_GET['token'] ?? '';
if (!$token) { die('Invalid token'); }
$stmt = $conn->prepare('SELECT id, reset_expires FROM users WHERE reset_token=? LIMIT 1');
$stmt->bind_param('s', $token); $stmt->execute(); $res = $stmt->get_result();
if (!$res || $res->num_rows === 0) { die('Invalid or expired token'); }
$row = $res->fetch_assoc();
if (strtotime($row['reset_expires']) < time()) { die('Token expired'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pass1 = $_POST['password']; $pass2 = $_POST['password2'];
    if ($pass1 !== $pass2) $error = 'Passwords do not match';
    else {
        $hash = password_hash($pass1, PASSWORD_DEFAULT);
        $upd = $conn->prepare('UPDATE users SET password=?, reset_token=NULL, reset_expires=NULL WHERE id=?');
        $upd->bind_param('si', $hash, $row['id']); $upd->execute();
        $success = 'Password updated. You can now <a href="index.php">login</a>.';
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Reset Password</title><link rel="stylesheet" href="style.css"></head><body>
<div class="header"><h1>Online Computer Classes</h1></div>
<div class="auth-wrap">
  <div class="card">
    <h2>Reset Password</h2>
    <?php if ($error): ?><p class="error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
    <?php if ($success): ?><p class="success"><?php echo $success; ?></p><?php endif; ?>
    <?php if (!$success): ?>
    <form method="post">
      <div class="form-group"><label>New Password</label><input type="password" name="password" required></div>
      <div class="form-group"><label>Confirm Password</label><input type="password" name="password2" required></div>
      <button type="submit">Set new password</button>
    </form>
    <?php endif; ?>
  </div>
</div>
</body></html>
