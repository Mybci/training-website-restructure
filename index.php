<?php
require 'db.php';
if (isset($_SESSION['user_id'])) { header('Location: home.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare('SELECT id, password, name FROM users WHERE email=? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows === 1) {
        $row = $res->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            header('Location: home.php'); exit;
        }
    }
    $error = 'Invalid login credentials';
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Online Computer Classes — Login</title><link rel="stylesheet" href="style.css"></head>
<body>
  <div class="header"><h1>Online Computer Classes</h1></div>
  <div class="auth-wrap">
    <div class="card">
      <h2>Student Login</h2>
      <p class="sub">Access your lessons after logging in.</p>
      <?php if ($error): ?><p class="error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
      <form method="post">
        <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
        <button type="submit">Login</button>
      </form>
      <div class="nav small mt-2">
        <a href="register.php">Create an account</a>
        <a href="forgot.php">Forgot password?</a>
        <a href="admin/login.php">Admin login</a>
      </div>
    </div>
  </div>
</body>
</html>
