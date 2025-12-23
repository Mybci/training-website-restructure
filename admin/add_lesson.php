<?php require __DIR__ . '/../db.php'; if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
function normalize_youtube_embed($url) {
  $url = trim($url);
  if ($url === '') return '';
  $patterns = [
    '/youtu\.be\/([A-Za-z0-9_-]{6,})/i',
    '/youtube\.com\/watch\?v=([A-Za-z0-9_-]{6,})/i',
    '/youtube\.com\/embed\/([A-Za-z0-9_-]{6,})/i'
  ];
  foreach ($patterns as $p) {
    if (preg_match($p, $url, $m)) {
      return 'https://www.youtube.com/embed/' . $m[1];
    }
  }
  if (strpos($url, 'youtube.com/embed/') !== false) {
    $parts = explode('?', $url, 2);
    return $parts[0];
  }
  return $url;
}
$cats = $conn->query('SELECT * FROM categories ORDER BY name');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $title = trim($_POST['title']); 
    $content = trim($_POST['content']); 
    
    // FIX: Replaced ?? and ?: for compatibility with older PHP versions
    $raw_video = isset($_POST['video_url']) ? $_POST['video_url'] : '';
    $video = normalize_youtube_embed($raw_video); 
    
    $cat = (isset($_POST['category_id']) && $_POST['category_id']) ? intval($_POST['category_id']) : 0;

    $stmt = $conn->prepare('INSERT INTO lessons (title,content,video_url,category_id) VALUES (?,?,?,?)');
    $stmt->bind_param('sssi', $title, $content, $video, $cat); 
    $stmt->execute();
    
    header('Location: dashboard.php'); 
    exit;
}

?><!doctype html><html><head><meta charset="utf-8"><title>Add Lesson — Online Computer Classes</title><link rel="stylesheet" href="../style.css"></head><body>
<div class="admin-wrapper">
  <aside class="sidebar">
    <h2>Admin Panel</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="add_lesson.php">➕ Add Lesson</a>
    <a href="categories.php">📚 Categories</a>
    <a href="logout.php">🚪 Logout</a>
  </aside>
  <main class="admin-content">
    <div class="admin-header">
      <h2>Add Lesson</h2>
      <div class="user">You are logged in as <?php echo htmlspecialchars($_SESSION['admin_user']); ?></div>
    </div>
    <div class="container round">
      <form method="post">
        <div class="form-group"><label>Title</label><input type="text" name="title" required></div>
        <div class="form-group"><label>Category</label><select name="category_id"><option value="0">-- None --</option><?php while($c=$cats->fetch_assoc()): ?><option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option><?php endwhile; ?></select></div>
        <div class="form-group"><label>Content (HTML allowed)</label><textarea name="content" rows="8" required></textarea></div>
        <div class="form-group"><label>YouTube URL (any format)</label><input type="text" name="video_url" placeholder="https://youtu.be/VIDEO or https://www.youtube.com/watch?v=VIDEO"></div>
        <button type="submit">Save Lesson</button>
      </form>
      <p class="small mt-2">Tip: Paste a normal YouTube link — we'll convert it to an embed link automatically.</p>
    </div>
  </main>
</div>
</body></html>
