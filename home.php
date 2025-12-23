<?php 
require 'db.php'; 
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; } 

// FIX: Replaced ?? with isset() ternary operators for PHP 5 compatibility
$search = trim(isset($_GET['q']) ? $_GET['q'] : ''); 
$cat = intval(isset($_GET['cat']) ? $_GET['cat'] : 0);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Home — Online Computer Classes</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header"><h1>Online Computer Classes</h1></div>
<div class="container">
  <div class="nav">
    <div>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
    <div style="margin-left:auto"><a href="logout.php">Logout</a></div>
  </div>

  <form method="get" style="margin-bottom:14px;display:flex;gap:8px;align-items:center">
    <input type="text" name="q" placeholder="Search lessons..." value="<?php echo htmlspecialchars($search); ?>" style="flex:1;padding:10px;border-radius:8px;border:1px solid #ddd">
    <select name="cat" style="padding:10px;border-radius:8px;border:1px solid #ddd">
      <option value="0">All categories</option>
      <?php 
      $cres = $conn->query('SELECT * FROM categories ORDER BY name'); 
      while($cc=$cres->fetch_assoc()): 
        $s = ($cc['id']==$cat)?'selected':''; ?>
        <option value="<?php echo $cc['id']; ?>" <?php echo $s; ?>><?php echo htmlspecialchars($cc['name']); ?></option>
      <?php endwhile; ?>
    </select>
    <button class="btn" type="submit">Search</button>
  </form>

  <?php
    $sql = "SELECT l.*, c.name as category_name FROM lessons l 
            LEFT JOIN categories c ON l.category_id = c.id";
    $clauses = [];
    $params = [];
    if ($search !== '') { 
        $clauses[] = "(l.title LIKE ? OR l.content LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    if ($cat > 0) { 
        $clauses[] = "l.category_id = ?";
        $params[] = $cat;
    }
    if (count($clauses)) $sql .= ' WHERE ' . implode(' AND ', $clauses);
    $sql .= ' ORDER BY l.created_at DESC';

    $stmt = $conn->prepare($sql);
    if (count($params)) {
        $types = '';
        foreach($params as $p) { $types .= is_int($p)?'i':'s'; }
        
        // FIX: Replaced splat operator (...$params) with call_user_func_array for older PHP versions
        $bind_names = array($types);
        for ($i=0; $i<count($params); $i++) {
            $bind_name = 'bind' . $i;
            $$bind_name = $params[$i];
            $bind_names[] = &$$bind_name;
        }
        call_user_func_array(array($stmt, 'bind_param'), $bind_names);
    }
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 0) echo '<p>No lessons found.</p>';

    while($r = $res->fetch_assoc()):
      // check progress
      $pstmt = $conn->prepare('SELECT 1 FROM lesson_progress WHERE user_id=? AND lesson_id=? LIMIT 1');
      $pstmt->bind_param('ii', $_SESSION['user_id'], $r['id']);
      $pstmt->execute();
      $pcheck = $pstmt->get_result();
      $completed = ($pcheck && $pcheck->num_rows>0);
  ?>
    <div class="lesson-card">
      <h3><?php echo htmlspecialchars($r['title']); ?></h3>
      <!-- FIX: Replaced ?? with isset() -->
      <p class="small">Category: <?php echo htmlspecialchars(isset($r['category_name']) ? $r['category_name'] : '—'); ?></p>
      <p class="small"><?php echo substr(strip_tags($r['content']),0,150); ?>...</p>
      <div style="display:flex;gap:8px;align-items:center;margin-top:8px">
        <a class="btn" href="lesson.php?id=<?php echo $r['id']; ?>">Open lesson</a>
        <?php if ($completed): ?>
          <button class="btn" style="background:#16a34a">✓ Completed</button>
          <button class="btn secondary" onclick="toggleComplete(<?php echo $r['id']; ?>, 'unmark')" style="background:#ef4444">Undo</button>
        <?php else: ?>
          <button class="btn" onclick="toggleComplete(<?php echo $r['id']; ?>, 'mark')">Mark as completed</button>
        <?php endif; ?>
      </div>
    </div>
  <?php endwhile; ?>
</div>

<script>
function toggleComplete(lessonId, action) {
  fetch('mark_progress.php', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({lesson_id: lessonId, action: action})
  }).then(r => r.json()).then(data => {
    if (data.ok) location.reload();
    else alert('Error');
  }).catch(e => alert('Error'));
}
</script>
</body>
</html>
