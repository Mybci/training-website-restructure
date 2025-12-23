<?php 
require 'db.php'; 
if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; } 

// FIX: Ensure ID is fetched without using the '??' operator
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $conn->prepare("SELECT * FROM lessons WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$lesson = $stmt->get_result()->fetch_assoc();

if (!$lesson) {
    die("Lesson not found.");
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?php echo htmlspecialchars($lesson['title']); ?></title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* Added basic responsive video container CSS */
    .video-container { position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; max-width: 100%; background: #000; }
    .video-container iframe, .video-container #player { position: absolute; top: 0; left: 0; width: 100%; height: 100%; }
  </style>
</head>
<body>
<div class="header"><h1>Online Computer Classes</h1></div>

<div class="container">
  <div class="nav">
    <a href="home.php">← Back to lessons</a>
    <div style="margin-left:auto"><a href="logout.php">Logout</a></div>
  </div>

  <h2><?php echo htmlspecialchars($lesson['title']); ?></h2>

  <?php if (!empty($lesson['video_url'])): ?>
    <div class="video-container">
      <div id="player"></div>
    </div>

    <script>
    function extractYouTubeID(url) {
      if (!url) return null;
      var m = url.match(/(?:youtube(?:-nocookie)?\.com\/(?:watch\?v=|embed\/|v\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/);
      return m ? m[1] : null;
    }

    var videoUrl = <?php echo json_encode($lesson['video_url']); ?>;
    var lessonId = <?php echo (int)$lesson['id']; ?>;
    var videoId = extractYouTubeID(videoUrl);

    (function() {
      if (document.getElementById('youtube-iframe-api')) return;
      var tag = document.createElement('script');
      tag.src = "https://www.youtube.com/iframe_api";
      tag.id = 'youtube-iframe-api';
      document.head.appendChild(tag);
    })();

    var player;
    var progressMarked = false;

    function onYouTubeIframeAPIReady() {
      if (!videoId) return;
      player = new YT.Player('player', {
        videoId: videoId,
        playerVars: {
          rel: 0,
          modestbranding: 1,
          controls: 1,
          iv_load_policy: 3
        },
        events: { 'onStateChange': onPlayerStateChange }
      });
    }

    function onPlayerStateChange(event) {
      if (event.data === YT.PlayerState.ENDED) {
        if (progressMarked) return;
        progressMarked = true;

        fetch('mark_progress.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ lesson_id: lessonId, action: 'mark' })
        }).then(function(r) { return r.json(); }).then(function(data) {
          if (data && data.ok) console.log('Lesson marked as watched.');
        }).catch(function(err) { console.error('Error marking progress', err); });
      }
    }
    </script>
  <?php endif; ?>

  <div style="margin-top:20px;"><?php echo nl2br(htmlspecialchars($lesson['content'])); ?></div>
</div>
</body>
</html>
