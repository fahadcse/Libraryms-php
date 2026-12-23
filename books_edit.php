<?php
require 'config.php';
requireAdmin();
$pdo = db();
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();
if (!$book) {
    flash('error', 'বই পাওয়া যায়নি।');
    redirect('/libraryms/books.php');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $author = $_POST['author'] ?? '';
    $isbn = $_POST['isbn'] ?? '';
    $category = $_POST['category'] ?? '';
    $total = (int)($_POST['total_copies'] ?? 1);
    $description = $_POST['description'] ?? '';
    if (!$title || !$author || !$isbn) {
        flash('error', 'টাইটেল, লেখক ও ISBN আবশ্যক।');
        redirect('/libraryms/books_edit.php?id=' . $id);
    }
    $image = $book['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . '/' . $image);
    }
    $available = $total;
    if ($book['available_copies'] > $total) {
        $available = $book['available_copies'];
    }
    try {
        $pdo->prepare("UPDATE books SET title = ?, author = ?, isbn = ?, category = ?, total_copies = ?, available_copies = ?, image = ?, description = ? WHERE id = ?")
            ->execute([$title, $author, $isbn, $category, $total, $available, $image, $description, $id]);
        flash('success', 'বইয়ের তথ্য আপডেট করা হয়েছে।');
        redirect('/libraryms/books.php');
    } catch (Exception $e) {
        flash('error', 'এই ISBN এর বইটি ইতিমধ্যে বিদ্যমান।');
        redirect('/libraryms/books_edit.php?id=' . $id);
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>বই সম্পাদনা | লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</title>
<style>
* {box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,Helvetica,sans-serif;background:#f8fafc;color:#1f2937;line-height:1.6;}
.navbar{background:#fff;border-bottom:1px solid #e5e7eb;position:sticky;top:0;z-index:100;}
.nav-inner{max-width:1100px;margin:0 auto;padding:0.75rem 1rem;display:flex;align-items:center;justify-content:space-between;gap:0.5rem;overflow-x:auto;}
.logo{font-size:1.25rem;font-weight:700;color:#2563eb;text-decoration:none;}
.nav-links{display:flex;gap:0.25rem;}
.nav-links a{padding:0.4rem 0.75rem;text-decoration:none;color:#374151;border-radius:6px;font-size:0.9rem;}
.main{max-width:1100px;margin:2rem auto;padding:0 1.5rem;}
.alert{padding:0.75rem 1rem;border-radius:6px;margin-bottom:1rem;font-size:0.95rem;}
.alert-error{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;}
.page-header h1{font-size:1.5rem;color:#1f2937;}
.card{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:1.5rem;margin-bottom:1.5rem;box-shadow:0 1px 3px rgba(0,0,0,0.08);}
.form-group{margin-bottom:1rem;}
.form-group label{display:block;margin-bottom:0.4rem;font-weight:600;font-size:0.95rem;color:#374151;}
.form-group input,.form-group select{width:100%;padding:0.55rem 0.75rem;border:1px solid #e5e7eb;border-radius:6px;font-size:1rem;}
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
      <a href="/libraryms/dashboard.php">ড্যাশবোর্ড</a>
      <a href="/libraryms/index.php" class="btn btn-outline btn-sm">হোম</a>
      <a href="/libraryms/books.php">বই</a>
      <a href="/libraryms/members.php">সদস্য</a>
      <a href="/libraryms/issues.php">ইস্যু / রিটার্ন</a>
      <a href="/libraryms/logout.php" class="btn btn-danger" style="padding:0.4rem 0.8rem;">লগআউট</a>
      <span style="color:#fff;padding:0.5rem 1rem;font-size:0.9rem;">
                <?= htmlspecialchars(currentUser()['username'] ?? '') ?> (<?= currentUser() && currentUser()['role'] === 'admin' ? 'এডমিন' : 'উপব্যবহারকারী' ?>)</span>
    </nav>
  </div>
</header>
<main class="main">
<?php if ($msg = flash('error')): ?><div class="alert alert-error"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<div class="page-header">
<h1>বইয়ের তথ্য সম্পাদনা</h1>
<a href="/libraryms/books.php" class="btn btn-outline">ফিরে যান</a>
</div>
<div class="card">
<form method="POST" enctype="multipart/form-data">
<div class="form-group"><label>শিরোনাম</label><input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required></div>
<div class="form-group"><label>লেখক</label><input type="text" name="author" value="<?= htmlspecialchars($book['author']) ?>" required></div>
<div class="form-group"><label>ISBN</label><input type="text" name="isbn" value="<?= htmlspecialchars($book['isbn']) ?>" required></div>
<div class="form-group"><label>ক্যাটাগরি</label><input type="text" name="category" value="<?= htmlspecialchars($book['category'] ?? '') ?>"></div>
<div class="form-group"><label>মোট কপি সংখ্যা</label><input type="number" name="total_copies" value="<?= $book['total_copies'] ?>" min="1" required></div>
<div class="form-group"><label>কভার ছবি</label><input type="file" name="image" accept="image/*"></div>
<div class="form-group"><label>বিস্তারিত</label><textarea name="description" rows="4"><?= htmlspecialchars($book['description'] ?? '') ?></textarea></div>
<button type="submit" class="btn btn-primary">আপডেট করুন</button>
</form>
</div>
</main>
<footer class="footer"><div class="container"><p>&copy; 2026 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</p></div></footer>
</body>
</html>
