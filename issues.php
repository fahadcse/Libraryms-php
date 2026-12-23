<?php
require 'config.php';
requireLogin();
$pdo = db();
$user = currentUser();
$isAdmin = isAdmin();

// Check if user_id column exists in members table
$cols = $pdo->query("PRAGMA table_info(members)")->fetchAll(PDO::FETCH_COLUMN, 1);
$memberInfo = null;

if (in_array('user_id', $cols)) {
    $member = $pdo->prepare("SELECT * FROM members WHERE user_id = ?");
    $member->execute([$user['id']]);
    $memberInfo = $member->fetch();
}

// If no member found via user_id, try fallback
if (!$memberInfo) {
    $member = $pdo->prepare("SELECT * FROM members WHERE id = ? LIMIT 1");
    $member->execute([$user['id']]);
    $memberInfo = $member->fetch();
}

// Still no match? 
if (!$memberInfo) {
    $memberInfo = ['id' => $user['id']]; // fallback
}

// Admin sees all issues, regular user sees only their own
if ($isAdmin) {
    $issues = $pdo->query("
        SELECT i.id, b.title AS book_title, m.name AS member_name, i.issue_date, i.due_date, i.status
        FROM issues i JOIN books b ON i.book_id=b.id JOIN members m ON i.member_id=m.id
        ORDER BY i.issue_date DESC
    ")->fetchAll();
} else {
    $issues = $pdo->prepare("
        SELECT i.id, b.title AS book_title, i.issue_date, i.due_date, i.status
        FROM issues i JOIN books b ON i.book_id=b.id 
        WHERE i.member_id = ?
        ORDER BY i.issue_date DESC
    ")->execute([$memberInfo['id'] ?? $user['id']])->fetchAll();
}
    // POST handling for admin actions
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isAdmin()) {
        $action = $_POST['action'] ?? '';
        if ($action === 'return_book') {
            $issueId = (int)($_POST['issue_id'] ?? 0);
            $pdo->prepare("UPDATE issues SET status = 'returned', return_date = datetime('now'), fine = 0 WHERE id = ?")->execute([$issueId]);
            flash('success', 'বই রিটার্ন করা হয়েছে।');
        }
    }
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>ইস্যু / রিটার্ন ব্যবস্থাপনা | লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</title>
<style>
* {box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,Helvetica,sans-serif;background:#f8fafc;color:#1f2937;line-height:1.6;}
.navbar{background:#fff;border-bottom:1px solid #e5e7eb;position:sticky;top:0;z-index:100;}
.nav-inner{max-width:1100px;margin:0 auto;padding:0.75rem 1rem;display:flex;align-items:center;justify-content:space-between;gap:0.5rem;overflow-x:auto;}
.logo{font-size:1.25rem;font-weight:700;color:#2563eb;text-decoration:none;}
.nav-links a{padding:0.4rem 0.75rem;text-decoration:none;color:#374151;border-radius:6px;font-size:0.9rem;}
.main{max-width:1100px;margin:2rem auto;padding:0 1.5rem;}
.alert{padding:0.75rem 1rem;border-radius:6px;margin-bottom:1rem;font-size:0.95rem;}
.alert-success{background:#dcfce7;color:#166534;border:1px solid #86efac;}
.alert-error{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;}
.page-header h1{font-size:1.5rem;color:#1f2937;}
.btn{padding:0.55rem 1rem;border:none;border-radius:6px;font-size:0.95rem;font-weight:500;cursor:pointer;text-decoration:none;font-family:inherit;}
.btn-primary{background:#2563eb;color:#fff;}
.btn-primary:hover{background:#1d4ed8;}
.btn-outline{background:transparent;border:1px solid #e5e7eb;color:#374151;}
.btn-outline:hover{background:#f3f4f6;}
.btn-success{background:#16a34a;color:#fff;}
.btn-success:hover{background:#15803d;}
.btn-danger{background:#dc2626;color:#fff;}
.btn-danger:hover{background:#b91c1c;}
.btn-sm{padding:0.4rem 0.7rem;font-size:0.85rem;}
.table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden;border:1px solid #e5e7eb;}
.table th,.table td{padding:0.75rem 0.75rem;text-align:left;border-bottom:1px solid #e5e7eb;vertical-align:top;}
.table th{background:#f3f4f6;font-weight:600;color:#374151;}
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
      <a href="/libraryms/index.php">হোম</a>
      <a href="/libraryms/books.php">বই</a>
      <a href="/libraryms/members.php">সদস্য</a>
      <a href="/libraryms/issues.php">ইস্যু / রিটার্ন</a>
      <?php if ($isAdmin): ?><a href="/libraryms/book_requests.php" style="background:#eff6ff;color:#2563eb;">বই রিকোয়েস্ট</a><?php endif; ?>
      <a href="/libraryms/logout.php" class="btn btn-danger">লগআউট</a>
      <span style="color:#fff;padding:0.5rem 1rem;font-size:0.9rem;">
                <?= htmlspecialchars(currentUser()['username'] ?? '') ?> (<?= currentUser() && currentUser()['role'] === 'admin' ? 'এডমিন' : 'উপব্যবহারকারী' ?>)</span>
    </nav>
  </div>
</header>
<main class="main">
<?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('error')): ?><div class="alert alert-error"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<div class="page-header">
<h1><?= $isAdmin ? 'ইস্যু / রিটার্ন ব্যবস্থাপনা' : 'আমার ইস্যু করা বই' ?></h1>
</div>
<?php if ($isAdmin): ?>
<!-- এডমিনের জন্য সমস্ত ইস্যু সমূহ -->
<div class="card">
<h2>সকল ইউজারের ইস্যু করা বই</h2>
<table class="table">
<thead><tr><th>#</th><th>বইয়ের নাম</th><th>লেখক</th><th>ইউজারের নাম </th><th>ইস্যু তারিখ</th><th>ফেরতের তারিখ</th><th>স্ট্যাটাস</th><th>এ্যাকশন</th></tr></thead>
<tbody>
<?php foreach ($issues as $i): ?>
<tr>
<td><?= $i['id'] ?></td>
<td><?= htmlspecialchars($i['book_title']) ?></td>
<td></td>
<td><?= htmlspecialchars($i['member_name']) ?></td>
<td><?= date('d-m-Y', strtotime($i['issue_date'])) ?></td>
<td><?= date('d-m-Y', strtotime($i['due_date'])) ?></td>
<td><span class="badge badge-<?= $i['status'] === 'returned' ? 'returned' : ($i['status'] === 'overdue' ? 'overdue' : 'issued') ?>"><?= $i['status'] === 'issued' ? 'ইস্যু করা হয়েছে' : ($i['status'] === 'returned' ? 'ফেরত আনা হয়েছে' : 'ডিউ_over') ?></span></td>
<td>
<?php if ($i['status'] !== 'returned'): ?>
<form method="POST" style="display:inline-block;" onsubmit="return confirm('Really return this book?')">
<input type="hidden" name="issue_id" value="<?= $i['id'] ?>">
<button type="submit" class="btn btn-success btn-sm" name="action" value="return_book">Return</button>
</form>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php if (count($issues) == 0): ?><div class="alert alert-info">কোন ইস্যু করা বই পাওয়া যায়নি।<?php endif; ?>
<!-- Goodwin user এর জন্য নিজের ইস্যু সমূহ  -->
<div class="card">
<h2>আমার ইস্যু করা বই</h2>
<table class="table">
<thead><tr><th>বইয়ের নাম</th><th>লেখক</th><th>ইস্যু তারিখ</th><th>ফেরতের তারিখ</th><th>স্ট্যাটাস</th><th>জরিমানা</th></tr></thead>
<tbody>
<?php foreach ($issues as $i): ?>
<tr>
<td><?= htmlspecialchars($i['book_title']) ?></td>
<td></td>
<td><?= date('d-m-Y', strtotime($i['issue_date'])) ?></td>
<td><?= date('d-m-Y', strtotime($i['due_date'])) ?></td>
<td><span class="badge badge-<?= $i['status'] === 'returned' ? 'returned' : ($i['status'] === 'overdue' ? 'overdue' : 'issued') ?>"><?= $i['status'] === 'issued' ? 'ইস্যু করা হয়েছে' : ($i['status'] === 'returned' ? 'ফেরত আনা হয়েছে' : 'ডিউ_over') ?></span></td>
<td><?= (!isset($i['fine']) || $i['fine'] == 0) ? '০' : '৳' . number_format($i['fine'], 2) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php if (count($issues) == 0): ?><div class="alert alert-info">আপনি এখনও কোন বই ইস্যু করেননি।</div><?php endif; ?>
</div>
<?php endif; ?>
</main>
<footer class="footer"><div class="container"><p>&copy; 2026 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</p></div></footer>
</body>
</html>