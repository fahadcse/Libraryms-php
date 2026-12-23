<?php
require 'config.php';
requireAdmin();
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requestId = (int)($_POST['request_id'] ?? 0);
    $action = $_POST['action'] ?? ''; // approve / reject
    $adminNote = $_POST['admin_note'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM book_requests WHERE id = ? AND status = 'pending'");
    $stmt->execute([$requestId]);
    $request = $stmt->fetch();
    if ($request) {
        if ($action === 'approve') {
            // বইyer available copies চেক
            $bookStmt = $pdo->prepare("SELECT available_copies FROM books WHERE id = ?");
            $bookStmt->execute([$request['book_id']]);
            $book = $bookStmt->fetch();
            if ($book && $book['available_copies'] > 0) {
                $pdo->beginTransaction();
                $pdo->prepare("UPDATE book_requests SET status = 'approved', admin_note = ?, processed_at = CURRENT_TIMESTAMP WHERE id = ?")
                    ->execute([$adminNote, $requestId]);
                $pdo->prepare("UPDATE books SET available_copies = available_copies - 1 WHERE id = ?")
                    ->execute([$request['book_id']]);
                $pdo->prepare("INSERT INTO issues (book_id, member_id, due_date, status) VALUES (?, ?, DATE('now', '+14 days'), 'issued')")
                    ->execute([$request['book_id'], $request['user_id']]);
                $pdo->commit();
                flash('success', 'বই এপ্রুভ ও ইস্যু করা হয়েছে।');
            } else {
                flash('error', 'বইটি এভেইলএবল নেই।');
            }
        } elseif ($action === 'reject') {
            $pdo->prepare("UPDATE book_requests SET status = 'rejected', admin_note = ?, processed_at = CURRENT_TIMESTAMP WHERE id = ?")
                ->execute([$adminNote, $requestId]);
            flash('success', 'রিকোয়েস্ট রিজেক্ট করা হয়েছে।');
        }
        redirect('/libraryms/book_requests.php');
    }
}
$requests = $pdo->query("
    SELECT br.*, b.title AS book_title, b.author, u.username 
    FROM book_requests br 
    JOIN books b ON br.book_id = b.id 
    JOIN users u ON br.user_id = u.id 
    ORDER BY br.request_date DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>বই রিকোয়েস্ট অ্যাপ্রুভাল | লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</title>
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
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;}
.page-header h1{font-size:1.5rem;color:#1f2937;}
.table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden;border:1px solid #e5e7eb;}
.table th,.table td{padding:0.75rem 0.75rem;text-align:left;border-bottom:1px solid #e5e7eb;vertical-align:top;}
.table th{background:#f3f4f6;font-weight:600;color:#374151;}
.badge{display:inline-block;padding:0.2rem 0.6rem;border-radius:999px;font-size:0.8rem;font-weight:600;color:#fff;}
.badge-pending{background:#ca8a04;}
.badge-approved{background:#16a34a;}
.badge-rejected{background:#dc2626;}
.btn{padding:0.55rem 1rem;border:none;border-radius:6px;font-size:0.95rem;font-weight:500;cursor:pointer;text-decoration:none;font-family:inherit;}
.btn-primary{background:#2563eb;color:#fff;}
.btn-primary:hover{background:#1d4ed8;}
.btn-success{background:#16a34a;color:#fff;}
.btn-success:hover{background:#15803d;}
.btn-danger{background:#dc2626;color:#fff;}
.btn-danger:hover{background:#b91c1c;}
.btn-outline{background:transparent;border:1px solid #e5e7eb;color:#374151;}
.btn-outline:hover{background:#f3f4f6;}
.btn-sm{padding:0.4rem 0.7rem;font-size:0.85rem;}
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
      <a href="/libraryms/book_requests.php" style="background:#eff6ff;color:#2563eb;">বই রিকোয়েস্ট</a>
      <a href="/libraryms/logout.php" class="btn btn-danger" style="padding:0.4rem 0.8rem;">লগআউট</a>
      <span style="color:#fff;padding:0.5rem 1rem;font-size:0.9rem;">
                <?= htmlspecialchars(currentUser()['username'] ?? '') ?> (<?= currentUser() && currentUser()['role'] === 'admin' ? 'এডমিন' : 'উপব্যবহারকারী' ?>)</span>
    </nav>
  </div>
</header>
<main class="main">
<?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('error')): ?><div class="alert alert-error"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<div class="page-header">
<h1>বই রিকোয়েস্ট এপ্রুভাল</h1>
<a href="/libraryms/dashboard.php" class="btn btn-outline">ড্যাশবোর্ডে ফিরে যান</a>
</div>
<?php if ($requests): ?>
<table class="table">
<thead><tr><th>ইউজার</th><th>বইয়ের নাম</th><th>লেখক</th><th>রিকোয়েস্ট তারিখ</th><th>স্ট্যাটাস</th><th>অ্যাপ্রুভ/রিজেক্ট</th></tr></thead>
<tbody>
<?php foreach ($requests as $r): ?>
<tr>
<td><?= htmlspecialchars($r['username']) ?></td>
<td><?= htmlspecialchars($r['book_title']) ?></td>
<td><?= htmlspecialchars($r['author']) ?></td>
<td><?= date('d-m-Y', strtotime($r['request_date'])) ?></td>
<td><span class="badge badge-<?= $r['status'] ?>"><?= $r['status'] === 'pending' ? 'Pending' : ($r['status'] === 'approved' ? 'Approved' : 'Rejected') ?></span></td>
<td>
<?php if ($r['status'] === 'pending'): ?>
<form method="POST" style="display:inline-block; margin-right:0.5rem;">
<input type="hidden" name="request_id" value="<?= $r['id'] ?>">
<input type="hidden" name="action" value="approve">
<input type="hidden" name="admin_note" value="অ্যাডমিন এপ্রুভ করেছেন">
<button type="submit" class="btn btn-success btn-sm">এপ্রুভ</button>
</form>
<form method="POST" style="display:inline-block;">
<input type="hidden" name="request_id" value="<?= $r['id'] ?>">
<input type="hidden" name="action" value="reject">
<input type="hidden" name="admin_note" value="অ্যাডমিন এপ্রুভ করেছেন">
<button type="submit" class="btn btn-danger btn-sm">রিজেক্ট</button>
</form>
<?php else: ?>
<span class="text-muted">প্রসেস করা হয়েছে</span>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php else: ?>
<p class="text-muted">কোন পেন্ডিং রিকোয়েস্ট নেই।</p>
<?php endif; ?>
</main>
<footer class="footer"><div class="container"><p>&copy; 2026 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</p></div></footer>
</body>
</html>
