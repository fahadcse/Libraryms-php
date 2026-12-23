<?php
require 'config.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $remarks = $_POST['remarks'] ?? '';
    if (!$name || !$email) {
        flash('error', 'নাম ও ইমেইল আবশ্যক।');
        redirect('/libraryms/members_add.php');
    }
    try {
        db()->prepare("INSERT INTO members (name, email, phone, address, remarks, is_active) VALUES (?, ?, ?, ?, ?, 1)")
            ->execute([$name, $email, $phone, $address, $remarks]);
        flash('success', 'সদস্য নিবন্ধিত করা হয়েছে।');
        redirect('/libraryms/members.php');
    } catch (Exception $e) {
        flash('error', 'এই ইমেইল ইতিমধ্যে নিবন্ধিত।');
        redirect('/libraryms/members_add.php');
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>নতুন সদস্য যোগ করুন | লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</title>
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
.form-group input,.form-group textarea{width:100%;padding:0.55rem 0.75rem;border:1px solid #e5e7eb;border-radius:6px;font-size:1rem;}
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
<h1>নতুন সদস্য যোগ করুন</h1>
<a href="/libraryms/members.php" class="btn btn-outline">ফিরে যান</a>
</div>
<div class="card">
<form method="POST">
<div class="form-group"><label>নাম</label><input type="text" name="name" required></div>
<div class="form-group"><label>ইমেইল</label><input type="email" name="email" required></div>
<div class="form-group"><label>ফোন</label><input type="text" name="phone"></div>
<div class="form-group"><label>ঠিকানা</label><textarea name="address"></textarea></div>
<div class="form-group"><label>প্রাথমিক রিমার্কস</label><textarea name="remarks"></textarea></div>
<button type="submit" class="btn btn-primary">নিবন্ধন করুন</button>
</form>
</div>
</main>
<footer class="footer"><div class="container"><p>&copy; 2026 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</p></div></footer>
</body>
</html>
