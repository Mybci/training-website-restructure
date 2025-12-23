<?php require __DIR__ . '/../db.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']); $password = trim($_POST['password']);
    if ($username === '' || $password === '') { $msg = 'Please fill all fields.'; }
    else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO admin (username,password) VALUES (?,?)');
        $stmt->bind_param('ss',$username,$hash);
        if ($stmt->execute()) {
            $msg = 'Admin created successfully. You can now <a href="login.php">login</a>. Remember to DELETE setup_admin.php.';
        } else { $msg = 'Error: ' . htmlspecialchars($stmt->error); }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Setup Admin — Online Computer Classes</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
  <div class="header">Online Computer Classes — Admin Setup</div>
  <div class="auth-wrap">
    <div class="card">
      <h2>Create Admin Account</h2>
      <p class="sub">Run this once, then delete this file for security.</p>
      <?php if ($msg) echo '<div class="notice">'.$msg.'</div>'; ?>
      <form method="post">
        <div class="form-group"><label>Username</label><input type="text" name="username" required></div>
        <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
        <button type="submit">Create Admin</button>
      </form>
      <p class="small mt-2"><a href="login.php">← Back to Admin Login</a></p>
    </div>
  </div>
</body>
</html>
