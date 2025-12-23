<?php require __DIR__ . '/../db.php'; if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; } ?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin Dashboard — Online Computer Classes</title><link rel="stylesheet" href="../style.css"></head><body>
<div class="admin-wrapper">
  <aside class="sidebar">
    <h2>Admin Panel</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="add_lesson.php">➕ Add Lesson</a>
    <a href="categories.php">📚 Categories</a>
    <a href="logout.php">🚪 Logout</a>
  </aside>
  <main class="admin-content">
    <div class="admin-header"><h2>Lessons</h2><div class="user">Welcome, <?php echo htmlspecialchars($_SESSION['admin_user']); ?></div></div>
    <table>
      <tr><th>Title</th><th>Category</th><th>Completed by (students)</th><th>Date</th><th>Actions</th></tr>
      <?php 
      $res = $conn->query('SELECT l.*, c.name as category_name, (SELECT COUNT(*) FROM lesson_progress p WHERE p.lesson_id = l.id) as completed_count FROM lessons l LEFT JOIN categories c ON l.category_id = c.id ORDER BY l.created_at DESC'); 
      if ($res->num_rows===0) echo '<tr><td colspan="5">No lessons yet.</td></tr>'; 
      while($r=$res->fetch_assoc()): ?>
        <tr>
          <td><?php echo htmlspecialchars($r['title']); ?></td>
          <td>
            <?php 
              // FIX: Replaced ?? with a standard ternary check
              echo htmlspecialchars(isset($r['category_name']) ? $r['category_name'] : '—'); 
            ?>
          </td>
          <td><?php echo intval($r['completed_count']); ?></td>
          <td><?php echo $r['created_at']; ?></td>
          <td><a href="edit_lesson.php?id=<?php echo $r['id']; ?>">Edit</a> | <a href="delete_lesson.php?id=<?php echo $r['id']; ?>" onclick="return confirm('Delete this lesson?')">Delete</a></td>
        </tr>
      <?php endwhile; ?>
    </table>
  </main>
</div>
</body></html>
