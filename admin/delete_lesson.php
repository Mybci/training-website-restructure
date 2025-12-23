<?php 
require __DIR__ . '/../db.php'; 
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; } 

// FIX: Replaced ?? with isset ternary for older PHP versions
$id = intval(isset($_GET['id']) ? $_GET['id'] : 0); 

if ($id) { 
    $conn->query('DELETE FROM lessons WHERE id=' . $id); 
} 

header('Location: dashboard.php'); 
exit; 
?>
