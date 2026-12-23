<?php
require 'config.php';
requireLogin();
$pdo = db();
$q = $_GET['q'] ?? '';
if ($q) {
    $like = "%$q%";
    $stmt = $pdo->prepare("SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR isbn LIKE ? ORDER BY id DESC");
    $stmt->execute([$like, $like, $like]);
    $books = $stmt->fetchAll();
} else {
    $books = $pdo->query("SELECT * FROM books ORDER BY id DESC")->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>বই ব্যবস্থাপনা | লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</title>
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
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem;}
.page-header h1{font-size:1.5rem;color:#1f2937;}
.search-box{margin-bottom:1rem;display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;}
.search-box input{flex:1;min-width:220px;padding:0.55rem 0.75rem;border:1px solid #e5e7eb;border-radius:6px;font-size:0.95rem;}
.btn{padding:0.55rem 1rem;border:none;border-radius:6px;font-size:0.95rem;font-weight:500;cursor:pointer;text-decoration:none;font-family:inherit;}
.btn-primary{background:#2563eb;color:#fff;}
.btn-primary:hover{background:#1d4ed8;}
.btn-outline{background:transparent;border:1px solid #e5e7eb;color:#374151;}
.btn-outline:hover{background:#f3f4f6;}
.btn-danger{background:#dc2626;color:#fff;}
.btn-danger:hover{background:#b91c1c;}
.btn-sm{padding:0.4rem 0.7rem;font-size:0.85rem;}
.table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden;border:1px solid #e5e7eb;}
.table th,.table td{padding:0.75rem 0.75rem;text-align:left;border-bottom:1px solid #e5e7eb;vertical-align:top;}
.table th{background:#f3f4f6;font-weight:600;color:#374151;}
.book-img{width:50px;height:60px;object-fit:cover;border-radius:4px;border:1px solid #e5e7eb;}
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
      <a href="/libraryms/books.php" style="background:#eff6ff;color:#2563eb;">বই</a>
      <a href="/libraryms/members.php">সদস্য</a>
      <a href="/libraryms/issues.php">ইস্যু / রিটার্ন</a>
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
<h1>বই তালিকা</h1>
<?php if (isAdmin()): ?><a href="/libraryms/books_add.php" class="btn btn-primary">+ নতুন বই যোগ করুন</a><?php endif; ?>
</div>
<div class="search-box">
<form method="GET" action="/libraryms/books.php">
<input type="text" name="q" placeholder="বই, লেখক বা ISBN দিয়ে খুঁজুন..." value="<?= htmlspecialchars($q) ?>">
<button type="submit" class="btn">খোঁজা</button>
<?php if ($q): ?><a href="/libraryms/books.php" class="btn btn-outline">রিসেট</a><?php endif; ?>
</form>
</div>
<table class="table">
<thead><tr><th>টাইটেল</th><th>লেখক</th><th>ISBN</th><th>ক্যাটাগরি</th><th>মোট কপি</th><th>এভেইলএবল কপি</th><th>ছবি</th><th>বিস্তারিত</th><th>এ্যাকশন</th></tr></thead>
<tbody>
<?php foreach ($books as $b): ?>
<tr>
<td><?= htmlspecialchars($b['title']) ?></td>
<td><?= htmlspecialchars($b['author']) ?></td>
<td><?= htmlspecialchars($b['isbn']) ?></td>
<td><?= htmlspecialchars($b['category'] ?? '') ?></td>
<td><?= $b['total_copies'] ?></td>
<td><?= $b['available_copies'] ?></td>
<td><?= $b['image'] ? "<img src='/libraryms/uploads/{$b['image']}' class='book-img' alt='cover'>" : '-' ?></td>
<td>
<?php if (isAdmin()): ?>
<a href="/libraryms/books_edit.php?id=<?= $b['id'] ?>" class="btn btn-outline btn-sm">সম্পাদনা</a>
<form method="POST" action="/libraryms/books_delete.php" style="display:inline;" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই বইটি ডিলিট করতে চান?');">
<input type="hidden" name="id" value="<?= $b['id'] ?>">
<button type="submit" class="btn btn-danger btn-sm">ডিলিট</button>
</form>
<?php else: ?>
<a href="/libraryms/book_details.php?id=<?= $b['id'] ?>" class="btn btn-outline btn-sm">দেখুন</a>
<?php endif; ?>
</td>
<td>
<a href="/libraryms/book_details.php?id=<?= $b['id'] ?>" class="btn btn-outline btn-sm">বিস্তারিত</a>
</td>
</tr>
<?php endforeach; ?>
<?php if (!$books): ?><tr><td colspan="9">কোন বই পাওয়া যায়নি।</td></tr><?php endif; ?>
</tbody>
</table>
</main>
<footer class="footer"><div class="container"><p>&copy; 2026 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</p></div></footer>
</body>
</html>
