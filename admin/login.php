<?php require __DIR__ . '/../db.php';
if (isset($_SESSION['admin_id'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username']); $pass = trim($_POST['password']);
    $stmt = $conn->prepare('SELECT id,password FROM admin WHERE username=? LIMIT 1');
    $stmt->bind_param('s',$user); $stmt->execute(); $res = $stmt->get_result();
    if ($res && $res->num_rows === 1) {
        $row = $res->fetch_assoc();
        if (password_verify($pass, $row['password'])) {
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_user'] = $user;
            header('Location: dashboard.php'); exit;
        }
    }
    $error = 'Invalid credentials';
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Login — Online Computer Classes</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <div class="header">Online Computer Classes — Admin</div>
  <div class="auth-wrap">
    <div class="card">
      <h2>Admin Login</h2>
      <p class="sub">Enter your credentials to access the dashboard.</p>
      <?php if ($error) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
      <form method="post">
        <div class="form-group"><label>Username</label><input type="text" name="username" required></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
        <button type="submit">Login</button>
      </form>
      <p class="small mt-2">First time? <a href="setup_admin.php">Create admin</a></p>
      <p class="small mt-1"><a href="../index.php">← Back to site</a></p>
    </div>
  </div>
</body>
</html>
