<?php
require 'db.php';
if (isset($_SESSION['user_id'])) { header('Location: home.php'); exit; }
$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password2 = $_POST['password2'];
    if ($password !== $password2) $error = 'Passwords do not match';
    else {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email=? LIMIT 1');
        $stmt->bind_param('s', $email); $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) $error = 'Email already registered';
        else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)');
            $ins->bind_param('sss',$name,$email,$hash);
            if ($ins->execute()) { $success = 'Account created — you can now log in.'; }
            else $error = 'Database error: ' . $ins->error;
        }
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Register — Online Computer Classes</title><link rel="stylesheet" href="style.css"></head><body>
  <div class="header"><h1>Online Computer Classes</h1></div>
  <div class="auth-wrap">
    <div class="card">
      <h2>Create Account</h2>
      <p class="sub">Join to access the lessons.</p>
      <?php if ($error): ?><p class="error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
      <?php if ($success): ?><p class="success"><?php echo htmlspecialchars($success); ?></p><?php endif; ?>
      <form method="post">
        <div class="form-group"><label>Full name</label><input type="text" name="name" required></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
        <div class="form-group"><label>Confirm Password</label><input type="password" name="password2" required></div>
        <button type="submit">Register</button>
      </form>
      <p class="small mt-2">Already have an account? <a href="index.php">Login</a></p>
    </div>
  </div>
</body></html>
