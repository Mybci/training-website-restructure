<?php require __DIR__ . '/../db.php'; if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name = trim($_POST['name']);
    if ($name !== '') {
        $stmt = $conn->prepare('INSERT INTO categories (name) VALUES (?)');
        $stmt->bind_param('s',$name); $stmt->execute();
    }
    header('Location: categories.php'); exit;
}
$res = $conn->query('SELECT * FROM categories ORDER BY name');
?><!doctype html><html><head><meta charset="utf-8"><title>Categories — Admin</title><link rel="stylesheet" href="../style.css"></head><body>
<div class="admin-wrapper">
  <aside class="sidebar">
    <h2>Admin Panel</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="add_lesson.php">➕ Add Lesson</a>
    <a href="categories.php">📚 Categories</a>
    <a href="logout.php">🚪 Logout</a>
  </aside>
  <main class="admin-content">
    <div class="admin-header"><h2>Categories</h2><div class="user">Welcome, <?php echo htmlspecialchars($_SESSION['admin_user']); ?></div></div>
    <div class="container round">
      <h3>Add Category</h3>
      <form method="post">
        <div class="form-group"><label>Name</label><input type="text" name="name" required></div>
        <button type="submit">Add</button>
      </form>
      <hr>
      <h3>Existing Categories</h3>
      <table><tr><th>Name</th><th>Actions</th></tr>
      <?php while($c = $res->fetch_assoc()): ?>
        <tr><td><?php echo htmlspecialchars($c['name']); ?></td>
        <td><a href="edit_category.php?id=<?php echo $c['id']; ?>">Edit</a> | <a href="delete_category.php?id=<?php echo $c['id']; ?>" onclick="return confirm('Delete category?')">Delete</a></td></tr>
      <?php endwhile; ?></table>
    </div>
  </main>
</div>
</body></html>