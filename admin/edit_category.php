<?php 
require __DIR__ . '/../db.php'; 
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

// FIX: Replaced ?? with isset ternary for PHP 5 compatibility
$id = intval(isset($_GET['id']) ? $_GET['id'] : 0); 

if (!$id) die('Missing id'); 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']); 
  $stmt = $conn->prepare('UPDATE categories SET name=? WHERE id=?'); 
  $stmt->bind_param('si', $name, $id); 
  $stmt->execute(); 
  header('Location: categories.php'); 
  exit;
}

$res = $conn->query('SELECT * FROM categories WHERE id=' . $id); 
if (!$res || $res->num_rows===0) die('Not found'); 
$cat = $res->fetch_assoc();
?>


<!doctype html><html><head><meta charset="utf-8"><title>Edit Category</title><link rel="stylesheet" href="../style.css"></head><body>
<div class="admin-wrapper">
  <aside class="sidebar">
    <h2>Admin Panel</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="add_lesson.php">➕ Add Lesson</a>
    <a href="categories.php">📚 Categories</a>
    <a href="logout.php">🚪 Logout</a>
  </aside>
  <main class="admin-content">
    <div class="admin-header"><h2>Edit Category</h2><div class="user">Welcome, <?php echo htmlspecialchars($_SESSION['admin_user']); ?></div></div>
    <div class="container round">
      <form method="post"><div class="form-group"><label>Name</label><input type="text" name="name" value="<?php echo htmlspecialchars($cat['name']); ?>" required></div><button type="submit">Update</button></form>
      <p class="small mt-2"><a href="categories.php">← Back</a></p>
    </div>
  </main>
</div>
</body></html>