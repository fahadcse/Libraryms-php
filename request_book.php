<?php
require 'config.php';
requireLogin();
$pdo = db();
$user = currentUser();
// পেজিনেশন সেটিংস
$limit = 20;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;
// সার্চ কুয়েরি
$search = $_GET['q'] ?? '';
$where = '';
$params = [];
if ($search !== '') {
    $where = "WHERE b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?";
    $like = "%$search%";
    $params = [$like, $like, $like];
}
// মোট বইয়ের সংখ্যা (পেজিনেশনের জন্য)
$countSql = "SELECT COUNT(*) FROM books b $where";
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalBooks = $countStmt->fetchColumn();
$totalPages = ceil($totalBooks / $limit);
// বইয়েরর তালিকা পর্যালোচনা
$sql = "SELECT b.id, b.title, b.author, b.isbn, b.category, b.total_copies, b.available_copies, b.image 
        FROM books b $where 
        ORDER BY b.title ASC 
        LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();
// ইউজারটা আগে থেকে রিকোয়েস্ট করা বইয়ের তালিকা
$myRequests = $pdo->prepare("
    SELECT br.*, b.title AS book_title 
    FROM book_requests br 
    JOIN books b ON br.book_id = b.id 
    WHERE br.user_id = ? AND br.status = 'pending'
");
$myRequests->execute([$user['id']]);
$myRequests = $myRequests->fetchAll();
// Already requested book IDs
$requestedBookIds = [];
foreach ($myRequests as $r) {
    $requestedBookIds[] = $r['book_id'];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookId = (int)($_POST['book_id'] ?? 0);
    // ডাবল রিকোয়েস্ট চেক
    $stmt = $pdo->prepare("SELECT id FROM book_requests WHERE book_id = ? AND user_id = ? AND status = 'pending'");
    $stmt->execute([$bookId, $user['id']]);
    if ($stmt->fetchColumn()) {
        flash('error', 'এই বইয়ের জন্য আপনি আগেই রিকোয়েস্ট পাঠিয়েছেন।');
        redirect('/libraryms/request_book.php');
    }
    $book = $pdo->prepare("SELECT * FROM books WHERE id = ? AND available_copies > 0");
    $book->execute([$bookId]);
    if (!$book->fetch()) {
        flash('error', 'এই বইটি বর্তমানে এভেইলএবল নেই।');
        redirect('/libraryms/request_book.php');
    }
    $pdo->prepare("INSERT INTO book_requests (book_id, user_id, status) VALUES (?, ?, 'pending')")
        ->execute([$bookId, $user['id']]);
    flash('success', 'বই রিকোয়েস্ট পাঠানো হয়েছে। এডমিন এপ্রুভালের অপেক্ষায়..');
    redirect('/libraryms/request_book.php?' . http_build_query(['q' => $search, 'page' => $page]));
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>বই রিকোয়েস্ট | লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</title>
<style>
* {box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,Helvetica,sans-serif;background:#f8fafc;color:#1f2937;line-height:1.6;}
.navbar{background:#fff;border-bottom:1px solid #e5e7eb;position:sticky;top:0;z-index:100;}
.nav-inner{max-width:1100px;margin:0 auto;padding:0.75rem 1rem;display:flex;align-items:center;justify-content:space-between;gap:0.5rem;overflow-x:auto;}
.logo{font-size:1.25rem;font-weight:700;color:#2563eb;text-decoration:none;}
.nav-links{display:flex;gap:0.25rem;}
.nav-links a{padding:0.4rem 0.75rem;text-decoration:none;color:#374151;border-radius:6px;font-size:0.9rem;}
.nav-links a:hover{background:#eff6ff;color:#2563eb;}
.main{max-width:1200px;margin:2rem auto;padding:0 1.5rem;}
.alert{padding:0.75rem 1rem;border-radius:6px;margin-bottom:1rem;font-size:0.95rem;}
.alert-success{background:#dcfce7;color:#166534;border:1px solid #86efac;}
.alert-error{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;}
.alert-info{background:#dbeafe;color:#1e40af;border:1px solid #bfdbfe;}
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
.book-img{width:60px;height:80px;object-fit:cover;border-radius:4px;border:1px solid #e5e7eb;}
.badge{display:inline-block;padding:0.2rem 0.6rem;border-radius:999px;font-size:0.8rem;font-weight:600;color:#fff;}
.badge-pending{background:#ca8a04;}
.badge-approved{background:#16a34a;}
.badge-rejected{background:#dc2626;}
.text-muted{color:#6b7280;font-size:0.85rem;}
.search-box{display:flex;gap:0.5rem;margin-bottom:1.5rem;flex-wrap:wrap;}
.search-box input[type="text"]{flex:1;min-width:250px;padding:0.55rem 0.75rem;border:1px solid #e5e7eb;border-radius:6px;font-size:0.95rem;}
.pagination{display:flex;gap:0.25rem;justify-content:center;margin-top:1.5rem;flex-wrap:wrap;}
.pagination a,.pagination span{padding:0.5rem 0.75rem;border:1px solid #e5e7eb;border-radius:6px;text-decoration:none;color:#374151;font-size:0.9rem;}
.pagination a:hover{background:#eff6ff;}
.pagination .current{background:#2563eb;color:#fff;border-color:#2563eb;}
.pagination .disabled{background:#f3f4f6;color:#9ca3af;cursor:not-allowed;}
.card{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:1.5rem;margin-bottom:1.5rem;box-shadow:0 1px 3px rgba(0,0,0,0.08);}
.card h2{margin-bottom:1rem;font-size:1.25rem;}
.empty-state{text-align:center;padding:2rem;color:#6b7280;}
.empty-state img{max-width:200px;opacity:0.3;}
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
      <a href="/libraryms/books.php">বই তালিকা</a>
      <a href="/libraryms/request_book.php" style="background:#eff6ff;color:#2563eb;">বই রিকোয়েস্ট</a>
      <a href="/libraryms/user_books.php">আমার বই</a>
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
<h1>বই রিকোয়েস্ট করুন</h1>
<a href="/libraryms/books.php" class="btn btn-outline">ফিরে যান</a>
</div>
<div class="card">
<h2>বই নির্বাচন করুন</h2>
<div class="search-box">
<form method="GET">
<input type="text" name="q" placeholder="বই, লেখক বা ISBN দিয়ে খুঁজুন..." value="<?= htmlspecialchars($search) ?>">
<button type="submit" class="btn btn-primary">সার্চ</button>
<?php if ($search): ?>
<a href="/libraryms/request_book.php" class="btn btn-outline">রিসেট</a>
<?php endif; ?>
</form>
</div>
<?php if ($books): ?>
<form method="POST">
<table class="table">
<thead><tr><th>ছবি</th><th>বইয়ের নাম</th><th>লেখক</th><th>ISBN</th><th>ক্যাটাগরি</th><th>এভেইলএবল কপি</th><th>এ্যাকশন</th></tr></thead>
<tbody>
<?php foreach ($books as $b): ?>
<tr>
<td>
<?php if ($b['image']): ?>
<img src="/libraryms/uploads/<?= $b['image'] ?>" class="book-img" alt="cover">
<?php else: ?>
<div style="width:60px;height:80px;background:#e5e7eb;display:flex;align-items:center;justify-content:center;border-radius:4px;">
<span class="text-muted" style="font-size:0.7rem;">ইমেজ  নেই</span>
</div>
<?php endif; ?>
</td>
<td><?= htmlspecialchars($b['title']) ?></td>
<td><?= htmlspecialchars($b['author']) ?></td>
<td><?= htmlspecialchars($b['isbn']) ?></td>
<td><?= htmlspecialchars($b['category'] ?? '-') ?></td>
<td><?= $b['available_copies'] ?></td>
<td>
<?php if (in_array($b['id'], $requestedBookIds)): ?>
<span class="badge badge-pending">পেন্ডিং</span>
<?php elseif ($b['available_copies'] > 0): ?>
<button type="submit" name="book_id" value="<?= $b['id'] ?>" class="btn btn-primary btn-sm">রিকোয়েস্ট করুন</button>
<?php else: ?>
<span class="badge badge-inactive">এভেইলএবল নেই</span>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<input type="hidden" name="q" value="<?= htmlspecialchars($search) ?>">
</form>
</div>
<!-- পেজিনেশন -->
<?php if ($totalPages > 1): ?>
<div class="pagination">
<?php if ($page > 1): ?>
<a href="?q=<?= urlencode($search) ?>&page=<?= $page - 1 ?>" class="btn btn-outline btn-sm">পূর্ববর্তী</a>
<?php else: ?>
<span class="btn btn-disabled btn-sm disabled">পূর্ববর্তী</span>
<?php endif; ?>
<?php for ($i = 1; $i <= $totalPages; $i++): ?>
<?php if ($i == $page || ($i > 1 && $i < $totalPages) || $i == 1 || $i == $totalPages): ?>
<?php if ($i == $page): ?>
<span class="current"><?= $i ?></span>
<?php else: ?>
<a href="?q=<?= urlencode($search) ?>&page=<?= $i ?>" class="btn btn-outline btn-sm"><?= $i ?></a>
<?php endif; ?>
<?php elseif ($i == 2 && $page > 3 || $i == $totalPages - 1 && $page < $totalPages - 2): ?>
<span>...</span>
<?php endif; ?>
<?php endfor; ?>
<?php if ($page < $totalPages): ?>
<a href="?q=<?= urlencode($search) ?>&page=<?= $page + 1 ?>" class="btn btn-outline btn-sm">পরবর্তী</a>
<?php else: ?>
<span class="btn btn-disabled btn-sm disabled">পরবর্তী</span>
<?php endif; ?>
</div>
<p style="text-align:center;margin-top:0.5rem;font-size:0.85rem;color:#6b7280;">
মোট <?= $totalBooks ?> বই | পেজ <?= $page ?> এর <?= $totalPages ?>
</p>
<?php endif; ?>
<?php else: ?>
<div class="empty-state">
<p>কোন বই পাওয়া যায়নি।</p>
</div>
<?php endif; ?>
</div>
<!-- আগের রিকোয়েস্ট -->
<?php if ($myRequests): ?>
<div class="card">
<h2>আমার আগের রিকোয়েস্ট (পেন্ডিং)</h2>
<table class="table">
<thead><tr><th>বইয়ের নাম</th><th>রিকোয়েস্ট তারিখ</th><th>স্ট্যাটাস</th></tr></thead>
<tbody>
<?php foreach ($myRequests as $r): ?>
<tr>
<td><?= htmlspecialchars($r['book_title']) ?></td>
<td><?= date('d-m-Y', strtotime($r['request_date'])) ?></td>
<td><span class="badge badge-pending">পেন্ডিং</span></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>
</main>
<footer class="footer"><div class="container"><p>&copy; 2026 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</p></div></footer>
</body>
</html>
