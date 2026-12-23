<?php
require 'config.php';
requireAdmin();
$pdo = db();
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$id]);
$member = $stmt->fetch();
if (!$member) {
    flash('error', 'সদস্য পাওয়া যায়নি।');
    redirect('/libraryms/members.php');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $remarks = $_POST['remarks'] ?? '';
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    if (!$name || !$email) {
        flash('error', 'নাম ও ইমেইল আবশ্যক।');
        redirect('/libraryms/members_edit.php?id=' . $id);
    }
    try {
        $pdo->prepare("UPDATE members SET name = ?, email = ?, phone = ?, address = ?, remarks = ?, is_active = ? WHERE id = ?")
            ->execute([$name, $email, $phone, $address, $remarks, $isActive, $id]);
        flash('success', 'সদস্যের তথ্য আপডেট করা হয়েছে।');
        redirect('/libraryms/members.php');
    } catch (Exception $e) {
        flash('error', 'এই ইমেইল ইতিমধ্যে নিবন্ধিত।');
        redirect('/libraryms/members_edit.php?id=' . $id);
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>সদস্য সম্পাদনা | লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</title>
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
.form-group input,.form-group select,.form-group textarea{width:100%;padding:0.55rem 0.75rem;border:1px solid #e5e7eb;border-radius:6px;font-size:1rem;}
.btn{padding:0.55rem 1rem;border:none;border-radius:6px;font-size:0.95rem;font-weight:500;cursor:pointer;text-decoration:none;font-family:inherit;}
.btn-primary{background:#2563eb;color:#fff;}
.btn-primary:hover{background:#1d4ed8;}
.btn-outline{background:transparent;border:1px solid #e5e7eb;color:#374151;}
.btn-outline:hover{background:#f3f4f6;}
.status-badge{display:inline-block;padding:0.2rem 0.6rem;border-radius:999px;font-size:0.8rem;font-weight:600;color:#fff;}
.status-active{background:#16a34a;}
.status-inactive{background:#dc2626;}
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
      <?php if (isAdmin()): ?><a href="/libraryms/book_requests.php" style="background:#eff6ff;color:#2563eb;">বই রিকোয়েস্ট</a><?php endif; ?>
      <a href="/libraryms/logout.php" class="btn btn-danger" style="padding:0.4rem 0.8rem;">লগআউট</a>
      <span style="color:#fff;padding:0.5rem 1rem;font-size:0.9rem;">
                <?= htmlspecialchars(currentUser()['username'] ?? '') ?> (<?= currentUser() && currentUser()['role'] === 'admin' ? 'এডমিন' : 'উপব্যবহারকারী' ?>)</span>
    </nav>
  </div>
</header>
<main class="main">
<?php if ($msg = flash('error')): ?><div class="alert alert-error"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<div class="page-header">
<h1>সদস্যের তথ্য সম্পাদনা</h1>
<a href="/libraryms/members.php" class="btn btn-outline">ফিরে যান</a>
</div>
<div class="card">
<form method="POST">
<div class="form-group"><label>নাম</label><input type="text" name="name" value="<?= htmlspecialchars($member['name']) ?>" required></div>
<div class="form-group"><label>ইমেইল</label><input type="email" name="email" value="<?= htmlspecialchars($member['email']) ?>" required></div>
<div class="form-group"><label>ফোন</label><input type="text" name="phone" value="<?= htmlspecialchars($member['phone'] ?? '') ?>"></div>
<div class="form-group"><label>ঠিকানা</label><textarea name="address"><?= htmlspecialchars($member['address'] ?? '') ?></textarea></div>
<div class="form-group"><label>রিমার্কস (ইউজার দেখতে পাবে)</label><textarea name="remarks" rows="3"><?= htmlspecialchars($member['remarks'] ?? '') ?></textarea></div>
<div class="form-group">
<label>স্ট্যাটাস</label><br>
<label style="margin-right:1rem;"><input type="radio" name="is_active" value="1" <?= $member['is_active'] ? 'checked' : '' ?>> সক্রিয়</label>
<label><input type="radio" name="is_active" value="0" <?= !$member['is_active'] ? 'checked' : '' ?>> নিষ্ক্রিয়</label>
</div>
<button type="submit" class="btn btn-primary">আপডেট করুন</button>
</form>
</div>
</main>
<footer class="footer"><div class="container"><p>&copy; 2026 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</p></div></footer>
</body>
</html>
