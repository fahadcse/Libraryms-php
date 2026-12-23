<?php
require 'config.php';
requireLogin();
$pdo = db();
$totalBooks = $pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalMembers = $pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
$issuedBooks = $pdo->query("SELECT COUNT(*) FROM issues WHERE status = 'issued'")->fetchColumn();
$overdueBooks = $pdo->query("SELECT COUNT(*) FROM issues WHERE status = 'overdue'")->fetchColumn();
// শুধু এডমিনের জন্য সাম্প্রতিক ইস্যু রেকর্ড
$recent = [];
if (isAdmin()) {
    $recent = $pdo->query("
        SELECT i.id, b.title, m.name, i.issue_date, i.due_date, i.status
        FROM issues i JOIN books b ON i.book_id=b.id JOIN members m ON i.member_id=m.id
        ORDER BY i.issue_date DESC LIMIT 5
    ")->fetchAll();
}

// обы пользователь-er জন্য তার অ্যাপ্রুভড বই রিকোয়েস্ট দেখান
$myApprovedBooks = [];
if (!isAdmin()) {
    $user = currentUser();
    $stmt = $pdo->prepare(
        "SELECT i.id, b.title, i.issue_date, i.due_date, i.status
         FROM issues i 
         JOIN books b ON i.book_id = b.id
         WHERE i.member_id = ? AND i.status = 'issued'
         ORDER BY i.issue_date DESC
        "
    );
    $stmt->execute([$user['id']]);
    $myApprovedBooks = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>ড্যাশবোর্ড | লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</title>
<style>
* {box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,Helvetica,sans-serif;background:#f8fafc;color:#1f2937;line-height:1.6;}
.navbar{background:#fff;border-bottom:1px solid #e5e7eb;position:sticky;top:0;z-index:100;}
.nav-inner{max-width:1100px;margin:0 auto;padding:0.75rem 1rem;display:flex;align-items:center;justify-content:space-between;gap:0.5rem;overflow-x:auto;}
.logo{font-size:1.25rem;font-weight:700;color:#2563eb;text-decoration:none;}
.nav-links{display:flex;gap:0.25rem;}
.nav-links a{padding:0.4rem 0.75rem;text-decoration:none;color:#374151;border-radius:6px;font-size:0.9rem;}
.nav-links a:hover{background:#eff6ff;color:#2563eb;}
.main{max-width:1100px;margin:2rem auto;padding:0 1.5rem;}
.alert{padding:0.75rem 1rem;border-radius:6px;margin-bottom:1rem;font-size:0.95rem;}
.alert-success{background:#dcfce7;color:#166534;border:1px solid #86efac;}
.alert-error{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;}
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;margin-bottom:2rem;}
.stat-card{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:1.25rem 1rem;text-align:center;box-shadow:0 1px 3px rgba(0,0,0,0.08);}
.stat-card h3{font-size:1.75rem;margin-bottom:0.25rem;color:#2563eb;}
.stat-card p{font-size:0.9rem;color:#6b7280;}
.card{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:1.5rem;margin-bottom:1.5rem;box-shadow:0 1px 3px rgba(0,0,0,0.08);}
.card h2{margin-bottom:1rem;font-size:1.25rem;}
.table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden;border:1px solid #e5e7eb;}
.table th,.table td{padding:0.75rem 0.75rem;text-align:left;border-bottom:1px solid #e5e7eb;}
.table th{background:#f3f4f6;font-weight:600;color:#374151;}
.btn{padding:0.55rem 1rem;border:none;border-radius:6px;font-size:0.95rem;font-weight:500;cursor:pointer;text-decoration:none;font-family:inherit;}
.btn-primary{background:#2563eb;color:#fff;}
.btn-primary:hover{background:#1d4ed8;}
.btn-danger{background:#dc2626;color:#fff;}
.btn-danger:hover{background:#b91c1c;}
.badge{display:inline-block;padding:0.2rem 0.6rem;border-radius:999px;font-size:0.8rem;font-weight:600;color:#fff;}
.badge-danger{background:#dc2626;}.badge-primary{background:#2563eb;}.badge-success{background:#16a34a;}.badge-secondary{background:#6b7280;}
.text-muted{color:#6b7280;font-size:0.85rem;}
.footer{border-top:1px solid #e5e7eb;background:#fff;padding:1rem 1.5rem;text-align:center;font-size:0.85rem;color:#6b7280;}
</style>
</head>
<body>
<header class="navbar">
  <div class="nav-inner">
    <a href="/" class="logo">📚 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</a>
    <nav class="nav-links">
      <a href="/libraryms/dashboard.php">ড্যাশবোর্ড</a>
      <a href="/libraryms/index.php" class="btn btn-outline btn-sm">হোম</a>
      <?php if (isAdmin()): ?>
      <a href="/libraryms/books.php">বই</a>
      <a href="/libraryms/members.php">সদস্য</a>
      <a href="/libraryms/issues.php">ইস্যু / রিটার্ন</a>
      <a href="/libraryms/book_requests.php" style="background:#eff6ff;color:#2563eb;">বই রিকোয়েস্ট</a>
      <?php else: ?>
      <a href="/libraryms/request_book.php">বই রিকোয়েস্ট</a>
      <a href="/libraryms/user_books.php">আমার বই</a>
      <?php endif; ?>
      <span style="color:#fff;padding:0.5rem 1rem;font-size:0.9rem;"><?= htmlspecialchars(currentUser()['username']) ?> (<?= currentUser()['role'] === 'admin' ? 'এডমিন' : 'উপব্যবহারকারী' ?>)</span>
      <a href="/libraryms/logout.php" class="btn btn-danger" style="padding:0.4rem 0.8rem;font-size:0.9rem;">লগআউট</a>
    </nav>
  </div>
</header>
<main class="main">
<?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('error')): ?><div class="alert alert-error"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<h1>ড্যাশবোর্ড</h1>
<?php if ($totalBooks == 0): ?>
<div class="alert alert-error">ড্যাশবোর্ডে কোন বই নেই। প্রথমে <a href="/libraryms/books.php">নতুন বই যোগ করুন</a> থেকে বই যোগ করুন।</div>
<?php endif; ?>
<div class="stats-grid">
  <div class="stat-card"><h3><?= $totalBooks ?></h3><p>মোট বই</p></div>
  <?php if (isAdmin()): ?>
  <div class="stat-card"><h3><?= $totalMembers ?></h3><p>মোট সদস্য</p></div>
  <div class="stat-card"><h3><?= $issuedBooks ?></h3><p>ইস্যু করা বই</p></div>
  <div class="stat-card"><h3 style="color:#dc2626;"><?= $overdueBooks ?></h3><p>অতিরিক্ত সময়ের বই</p></div>
  <?php endif; ?>
</div>
<div class="card">
<h2>আমার এপ্রুভ বই রিকোয়েস্ট</h2>
<?php if ($myApprovedBooks): ?>
<table class="table">
<thead><tr><th>বইয়ের নাম</th><th>ইস্যু তারিখ</th><th>ফেরতের তারিখ</th><th>স্ট্যাটাস</th></tr></thead>
<tbody>
<?php foreach ($myApprovedBooks as $b): ?>
<tr>
<td><?= htmlspecialchars($b['title']) ?></td>
<td><?= date('d-m-Y', strtotime($b['issue_date'])) ?></td>
<td><?= date('d-m-Y', strtotime($b['due_date'])) ?></td>
<td><span class="badge badge-issued">ইস্যু করা হয়েছে</span></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php else: ?>
<div class="alert alert-info">আপনার কোনো বই রিকোয়েস্ট এপ্রুভহয়নি বা বই আছে না।</div>
<?php endif; ?>
</div>
<?php if (isAdmin() && $recent): ?>
<div class="card">
<h2>সাম্প্রতিক ইস্যু রেকর্ড</h2>
<table class="table">
<thead><tr><th>বইয়ের নাম</th><th>সদস্য</th><th>ইস্যু তারিখ</th><th>ফেরতের তারিখ</th><th>স্ট্যাটাস</th></tr></thead>
<tbody>
<?php foreach ($recent as $r): ?>
<tr>
<td><?= htmlspecialchars($r['title']) ?></td>
<td><?= htmlspecialchars($r['name']) ?></td>
<td><?= date('d-m-Y', strtotime($r['issue_date'])) ?></td>
<td><?= date('d-m-Y', strtotime($r['due_date'])) ?></td>
<td><span class="badge <?= $r['status'] === 'overdue' ? 'badge-danger' : 'badge-primary' ?>"><?= htmlspecialchars($r['status']) ?></span></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>
</main>
<footer class="footer"><div class="container"><p>&copy; 2026 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম | Waterfall Model</p></div></footer>
</body>
</html>
