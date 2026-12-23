<?php
require 'config.php';
requireLogin();
$pdo = db();
$user = currentUser();

//members table-record খুঁজে বের করুন (user_id দ্বারা লিঙ্ক)
$userInfo = $pdo->prepare("SELECT * FROM members WHERE user_id = ?");
$userInfo->execute([$user['id']]);
$userInfo = $userInfo->fetch();
//users table থেকে unique_id
$userUniqueId = $user['unique_id'] ?? 'N/A';

//（member_id）
$myBooks = $pdo->prepare("
    SELECT i.id, b.title, b.author, b.image, i.issue_date, i.due_date, i.return_date, i.fine, i.status
    FROM issues i 
    JOIN books b ON i.book_id = b.id 
    WHERE i.member_id = ? 
    ORDER BY i.issue_date DESC
");
$myBooks->execute([$userInfo['id'] ?? $user['id']]);
$myBooks = $myBooks->fetchAll();
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>আমার অ্যাকাউন্ট | লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</title>
<style>
* {box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,Helvetica,sans-serif;background:#f8fafc;color:#1f2937;line-height:1.6;}
.navbar{background:#fff;border-bottom:1px solid #e5e7eb;position:sticky;top:0;z-index:100;}
.nav-inner{max-width:1100px;margin:0 auto;padding:0.75rem 1rem;display:flex;align-items:center;justify-content:space-between;gap:0.5rem;overflow-x:auto;}
.logo{font-size:1.25rem;font-weight:700;color:#2563eb;text-decoration:none;}
.nav-links a{padding:0.4rem 0.75rem;text-decoration:none;color:#374151;border-radius:6px;font-size:0.9rem;}
.main{max-width:1100px;margin:2rem auto;padding:0 1.5rem;}
.alert{padding:0.75rem 1rem;border-radius:6px;margin-bottom:1rem;font-size:0.95rem;}
.alert-info{background:#dbeafe;color:#1e40af;border:1px solid #bfdbfe;}
.alert-error{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;}
.page-header h1{font-size:1.5rem;color:#1f2937;}
.card{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:1.5rem;margin-bottom:1.5rem;box-shadow:0 1px 3px rgba(0,0,0,0.08);}
.card h2{margin-bottom:1rem;font-size:1.25rem;}
.table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden;border:1px solid #e5e7eb;}
.table th,.table td{padding:0.75rem 0.75rem;text-align:left;border-bottom:1px solid #e5e7eb;vertical-align:top;}
.table th{background:#f3f4f6;font-weight:600;color:#374151;}
.book-img{width:50px;height:60px;object-fit:cover;border-radius:4px;border:1px solid #e5e7eb;}
.badge{display:inline-block;padding:0.2rem 0.6rem;border-radius:999px;font-size:0.8rem;font-weight:600;color:#fff;}
.badge-active{background:#16a34a;}
.badge-inactive{background:#dc2626;}
.badge-issued{background:#2563eb;}
.badge-returned{background:#16a34a;}
.badge-overdue{background:#dc2626;}
.text-muted{color:#6b7280;font-size:0.85rem;}
.btn{padding:0.55rem 1rem;border:none;border-radius:6px;font-size:0.95rem;font-weight:500;cursor:pointer;text-decoration:none;font-family:inherit;}
.btn-primary{background:#2563eb;color:#fff;}
.btn-primary:hover{background:#1d4ed8;}
.btn-outline{background:transparent;border:1px solid #e5e7eb;color:#374151;}
.btn-outline:hover{background:#f3f4f6;}
.footer{border-top:1px solid #e5e7eb;background:#fff;padding:1rem 1.5rem;text-align:center;font-size:0.85rem;color:#6b7280;}
</style>
</head>
<body>
<header class="navbar">
  <div class="nav-inner">
    <a href="/" class="logo">📚 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</a>
    <nav class="nav-links">
      <a href="/libraryms/dashboard.php" class="btn btn-outline btn-sm">ড্যাশবোর্ড</a>
      <a href="/libraryms/index.php" class="btn btn-outline btn-sm">হোম</a>
      <a href="/libraryms/books.php" style="background:#eff6ff;color:#2563eb;">বই তালিকা</a>
      <a href="/libraryms/request_book.php" class="btn btn-outline btn-sm">বই রিকোয়েস্ট</a>
      <a href="/libraryms/user_books.php" style="background:#eff6ff;color:#2563eb;">আমার অ্যাকাউন্ট</a>
      <a href="/libraryms/logout.php" class="btn btn-danger">লগআউট</a>
      <span style="color:#fff;padding:0.5rem 1rem;font-size:0.9rem;">
                <?= htmlspecialchars(currentUser()['username'] ?? '') ?> (<?= currentUser() && currentUser()['role'] === 'admin' ? 'এডমিন' : 'উপব্যবহারকারী' ?>)</span>
    </nav>
  </div>
</header>
<main class="main">
<div class="page-header">
<h1>আমার অ্যাকাউন্ট</h1>
<a href="/libraryms/request_book.php" class="btn btn-primary">নতুন বই রিকোয়েস্ট করুন</a>
</div>
<div class="card">
<h2>আমার অ্যাকাউন্ট তথ্য</h2>
<table class="table">
<tr><th>নাম</th><td><?= htmlspecialchars($userInfo['name'] ?? '-') ?></td></tr>
<tr><th>ইমেইল</th><td><?= htmlspecialchars($userInfo['email'] ?? '-') ?></td></tr>
<tr>
<th>আইডি (Unique ID)</th>
<td><?= htmlspecialchars($userUniqueId) ?></td>
</tr>
<tr><th>ফোন</th><td><?= htmlspecialchars($userInfo['phone'] ?? '-') ?></td></tr>
<tr><th>ঠিকানা</th><td><?= htmlspecialchars($userInfo['address'] ?? '-') ?></td></tr>
<tr>
<th>স্ট্যাটাস</th>
<td>
  <span class="badge <?= $userInfo['is_active'] ? 'badge-active' : 'badge-inactive' ?>">
    <?= $userInfo['is_active'] ? 'সক্রিয়' : 'নিষ্ক্রিয়' ?>
  </span>
</td>
</tr>
<tr>
<th>রিমার্কস</th>
<td>
  <?php if ($userInfo['remarks']): ?>
    <p><?= htmlspecialchars($userInfo['remarks']) ?></p>
  <?php else: ?>
    <span class="text-muted">কোন রিমার্কস নেই</span>
  <?php endif; ?>
</td>
</tr>
</table>
</div>
<div class="card">
<h2>আমার ইস্যু করা বই</h2>
<?php if ($myBooks): ?>
<table class="table">
<thead><tr><th>বইয়ের নাম</th><th>লেখক</th><th>ইস্যু তারিখ</th><th>ফেরতের তারিখ</th><th>স্ট্যাটাস</th><th>জরিমানা</th></tr></thead>
<tbody>
<?php foreach ($myBooks as $b): ?>
<tr>
<td>
<?php if ($b['image']): ?>
<img src="/libraryms/uploads/<?= $b['image'] ?>" class="book-img" alt="cover">
<?php endif; ?>
<?= htmlspecialchars($b['title']) ?>
</td>
<td><?= htmlspecialchars($b['author']) ?></td>
<td><?= date('d-m-Y', strtotime($b['issue_date'])) ?></td>
<td><?= date('d-m-Y', strtotime($b['due_date'])) ?></td>
<td><span class="badge badge-<?= $b['status'] === 'returned' ? 'returned' : ($b['status'] === 'overdue' ? 'overdue' : 'issued') ?>"><?= $b['status'] === 'issued' ? 'ইস্যু করা হয়েছে' : ($b['status'] === 'returned' ? 'ফেরত আনা হয়েছে' : 'ডিউ_over') ?></span></td>
<td><?= $b['fine'] > 0 ? '৳' . number_format($b['fine'], 2) : '০' ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php else: ?>
<div class="alert alert-info">আপনি এখনও কোন বই ইস্যু করেননি।</div>
<?php endif; ?>
</div>
</main>
<footer class="footer"><div class="container"><p>&copy; 2026 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</p></div></footer>
</body>
</html>