<?php
require 'config.php';
requireLogin();
$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();
if (!$book) {
    flash('error', 'বই পাওয়া যায়নি।');
    redirect('/libraryms/books.php');
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($book['title']) ?> | লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</title>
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
.alert-info{background:#dbeafe;color:#1e40af;border:1px solid #bfdbfe;}
.card{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:1.5rem;margin-bottom:1.5rem;box-shadow:0 1px 3px rgba(0,0,0,0.08);}
.card h2{margin-bottom:1rem;font-size:1.25rem;}
.detail-grid{display:grid;grid-template-columns:1fr 2fr;gap:2rem;}
.book-img-large{width:100%;max-width:300px;height:auto;border-radius:8px;border:1px solid #e5e7eb;}
.detail-field{margin-bottom:0.75rem;}
.detail-field strong{color:#374151;}
.detail-value{color:#4b5563;}
.btn{padding:0.55rem 1rem;border:none;border-radius:6px;font-size:0.95rem;font-weight:500;cursor:pointer;text-decoration:none;font-family:inherit;}
.btn-primary{background:#2563eb;color:#fff;}
.btn-primary:hover{background:#1d4ed8;}
.btn-outline{background:transparent;border:1px solid #e5e7eb;color:#374151;}
.btn-outline:hover{background:#f3f4f6;}
.status-badge{display:inline-block;padding:0.2rem 0.6rem;border-radius:999px;font-size:0.8rem;font-weight:600;color:#fff;}
.status-available{background:#16a34a;}
.status-unavailable{background:#dc2626;}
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
      <a href="/libraryms/books.php">বই তালিকা</a>
      <a href="/libraryms/request_book.php">বই রিকোয়েস্ট</a>
      <a href="/libraryms/user_books.php">আমার বই</a>
      <a href="/libraryms/logout.php" class="btn btn-danger" style="padding:0.4rem 0.8rem;">লগআউট</a>
      <span style="color:#fff;padding:0.5rem 1rem;font-size:0.9rem;">
                <?= htmlspecialchars(currentUser()['username'] ?? '') ?> (<?= currentUser() && currentUser()['role'] === 'admin' ? 'এডমিন' : 'উপব্যবহারকারী' ?>)</span>
    </nav>
  </div>
</header>
<main class="main">
<div class="page-header">
<h1>বইয়ের বিস্তারিত</h1>
<a href="/libraryms/books.php" class="btn btn-outline">বইয়ের তালিকায় ফিরে যান</a>
</div>
<div class="card">
<div class="detail-grid">
<div style="max-width:300px;">
<?php if ($book['image']): ?>
<img src="/libraryms/uploads/<?= $book['image'] ?>" class="book-img-large" alt="<?= htmlspecialchars($book['title']) ?>">
<?php else: ?>
<div style="width:300px;height:400px;background:#e5e7eb;display:flex;align-items:center;justify-content:center;border-radius:8px;">
<span class="text-muted">কভার ছবি নেই</span>
</div>
<?php endif; ?>
</div>
<div>
<h2 style="font-size:1.5rem;margin-bottom:0.5rem;"><?= htmlspecialchars($book['title']) ?></h2>
<div class="detail-field">
<strong>লেখক:</th><td>
<strong>লেখক:</strong> <span class="detail-value"><?= htmlspecialchars($book['author']) ?></span>
</div>
<div class="detail-field">
<strong>ISBN:</strong> <span class="detail-value"><?= htmlspecialchars($book['isbn']) ?></span>
</div>
<div class="detail-field">
<strong>ক্যাটাগরি:</strong> <span class="detail-value"><?= htmlspecialchars($book['category'] ?? 'অনির্ধারিত') ?></span>
</div>
<div class="detail-field">
<strong>মোট কপি:</strong> <span class="detail-value"><?= $book['total_copies'] ?></span>
</div>
<div class="detail-field">
<strong>এভেইলএবল কপি:</strong> <span class="detail-value"><?= $book['available_copies'] ?></span>
</div>
<div class="detail-field">
<strong>স্ট্যাটাস:</strong>
<?php if ($book['available_copies'] > 0): ?>
<span class="badge status-available">এভেইলএবল</span>
<?php else: ?>
<span class="badge status-unavailable">এভেইলএবল নেই</span>
<?php endif; ?>
</div>
<?php if ($book['created_at']): ?>
<div class="detail-field">
<strong>এনলিস্টেড:</strong> <span class="detail-value"><?= date('d-m-Y', strtotime($book['created_at'])) ?></span>
</div>
<?php endif; ?>
</div>
</div>
<div class="detail-field" style="margin-top:1.5rem;">
<strong>বিবরণ:</strong>
<?php if ($book['description']): ?>
<p class="detail-value"><?= htmlspecialchars($book['description']) ?></p>
<?php else: ?>
<p class="detail-value text-muted"><?= htmlspecialchars($book['title']) ?> বইটি লাইব্রেরীতে এভেইলএবল রয়েছে। <?php if ($book['available_copies'] > 0): ?>এই বইটি রিকোয়েস্ট করতে পারেন।<?php else: ?>এই বইটি বর্তমানে উপলব্ধ নেই।<?php endif; ?></p>
<?php endif; ?>
</div>
</div>
</main>
<footer class="footer"><div class="container"><p>&copy; 2026 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</p></div></footer>
</body>
</html>
