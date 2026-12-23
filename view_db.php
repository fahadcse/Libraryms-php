<?php
require 'config.php';
requireAdmin();
$pdo = db();
// সব টেবিলের নাম পাওয়া
$tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>ডাটাবেস ভিউয়ার | লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</title>
<style>
* {box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,Helvetica,sans-serif;background:#f8fafc;color:#1f2937;line-height:1.6;}
.navbar{background:#fff;border-bottom:1px solid #e5e7eb;position:sticky;top:0;z-index:100;}
.nav-inner{max-width:1100px;margin:0 auto;padding:0.75rem 1rem;display:flex;align-items:center;justify-content:space-between;gap:0.5rem;overflow-x:auto;}
.logo{font-size:1.25rem;font-weight:700;color:#2563eb;text-decoration:none;}
.nav-links a{padding:0.4rem 0.75rem;text-decoration:none;color:#374151;border-radius:6px;font-size:0.9rem;}
.main{max-width:1100px;margin:1.5rem auto;padding:0 1rem;}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:0.5rem;}
.page-header h1{font-size:1.5rem;color:#1f2937;}
.table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden;border:1px solid #e5e7eb;margin-bottom:0.5rem;}
.table th{padding:0.2rem 0.3rem;text-align:left;border-bottom:1px solid #e5e7eb;vertical-align:top;line-height:1.2;}
.table td{padding:0.2rem 0.3rem;text-align:left;border-bottom:1px solid #e5e7eb;vertical-align:top;word-break:break-word;line-height:1.2;}
.table th{background:#f3f4f6;font-weight:600;color:#374151;}
.btn{padding:0.55rem 1rem;border:none;border-radius:6px;font-size:0.95rem;font-weight:500;cursor:pointer;text-decoration:none;font-family:inherit;}
.btn-primary{background:#2563eb;color:#fff;}
.btn-primary:hover{background:#1d4ed8;}
.btn-outline{background:transparent;border:1px solid #e5e7eb;color:#374151;}
.btn-outline:hover{background:#f3f4f6;}
.footer{border-top:1px solid #e5e7eb;background:#fff;padding:1rem 1.5rem;text-align:center;font-size:0.85rem;color:#6b7280;}
.card{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:0.75rem;margin-bottom:0.5rem;box-shadow:0 1px 3px rgba(0,0,0,0.08);}
.text-muted{color:#6b7280;font-size:0.85rem;}
</style>
</head>
<body>
<header class="navbar">
  <div class="nav-inner">
    <a href="/" class="logo">📚 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</a>
    <nav class="nav-links">
      <a href="/libraryms/dashboard.php" class="btn btn-outline btn-sm">ড্যাশবোর্ড</a>
      <a href="/libraryms/index.php" class="btn btn-outline btn-sm">হোম</a>
      <a href="/libraryms/books.php">বই</a>
      <a href="/libraryms/members.php">সদস্য</a>
      <a href="/libraryms/issues.php">ইস্যু / রিটার্ন</a>
      <a href="/libraryms/logout.php" class="btn btn-danger">লগআউট</a>
      <span style="color:#fff;padding:0.5rem 1rem;font-size:0.9rem;">
                <?= htmlspecialchars(currentUser()['username'] ?? '') ?> (<?= currentUser() && currentUser()['role'] === 'admin' ? 'এডমিন' : 'উপব্যবহারকারী' ?>)</span>
    </nav>
  </div>
</header>
<main class="main">
<div class="page-header">
<h1>ডাটাবেস ভিউয়ার</h1>
<a href="/libraryms/dashboard.php" class="btn btn-outline">ড্যাশবোর্ডে ফেরে যাওয়া</a>
</div>
<?php foreach ($tables as $tableName): ?>
<div class="card">
<h2 style="margin-bottom:1rem;">টেবিল: <?= htmlspecialchars($tableName) ?></h2>
<?php
$rows = $pdo->query("SELECT * FROM $tableName")->fetchAll();
if ($rows):
    $columns = array_keys($rows[0]);
?>
<table class="table">
<thead>
<tr>
<?php foreach ($columns as $col): ?>
<th><?= htmlspecialchars($col) ?></th>
<?php endforeach; ?>
</tr>
</thead>
<tbody>
<?php foreach ($rows as $row): ?>
<tr>
<?php foreach ($columns as $col): ?>
<td><?= htmlspecialchars($row[$col] ?? '') ?></td>
<?php endforeach; ?>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php else: ?>
<p class="text-muted">কোন ডাটা নেই।</p>
<?php endif; ?>
</div>
<?php endforeach; ?>
</main>
<footer class="footer"><div class="container"><p>&copy; 2026 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</p></div></footer>
</body>
</html>
