<?php
require 'config.php';
requireLogin();
$pdo = db();
$user = currentUser();
$isAdmin = isAdmin();
// এডমিন সব সদস্য দেখবে, সাধারণ ইউজার শুধু নিজের ডাটা দেখবে
if ($isAdmin) {
    //Members তালিকেতে Unique ID দেখান জন্য, users table থেকে IDambil korun
    $members = $pdo->query("SELECT m.*, u.unique_id FROM members m LEFT JOIN users u ON m.user_id = u.id ORDER BY m.id DESC")->fetchAll();
} else {
    $stmt = $pdo->prepare("SELECT m.*, u.unique_id FROM members m LEFT JOIN users u ON m.user_id = u.id WHERE m.name = ? OR m.email = ? ORDER BY m.id DESC");
    $stmt->execute([$user['username'], $user['username']]);
    $members = $stmt->fetchAll();
}
// পোস্ট হ্যান্ডলিং - শুধু এডমিন স্ট্যাটাস ও রিমার্কস আপডেট করতে পারবে
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isAdmin()) {
    $action = $_POST['action'] ?? '';
    if ($action === 'deactivate') {
        $memberId = (int)($_POST['member_id'] ?? 0);
        $pdo->prepare("UPDATE members SET is_active = 0 WHERE id = ?")->execute([$memberId]);
        flash('success', 'সদস্য নিষ্ক্রিয় করা হয়েছে।');
    } elseif ($action === 'activate') {
        $memberId = (int)($_POST['member_id'] ?? 0);
        $pdo->prepare("UPDATE members SET is_active = 1 WHERE id = ?")->execute([$memberId]);
        flash('success', 'সদস্য সক্রিয় করা হয়েছে।');
    } elseif ($action === 'delete') {
        $memberId = (int)($_POST['member_id'] ?? 0);
        $pdo->prepare("DELETE FROM members WHERE id = ?")->execute([$memberId]);
        flash('success', 'সদস্য ডিলিট করা হয়েছে।');
    } elseif ($action === 'delete_all_confirm') {
        if (isset($_POST['confirm_delete_all'])) {
            $pdo->prepare("DELETE FROM members")->execute();
            flash('success', 'সব সদস্য ডিলিট করা হয়েছে।');
        }
    }
    redirect('/libraryms/members.php');
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>সদস্য ম্যানেজমেন্ট | লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</title>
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
.badge{display:inline-block;padding:0.2rem 0.6rem;border-radius:999px;font-size:0.8rem;font-weight:600;color:#fff;}
.badge-active{background:#16a34a;}
.badge-inactive{background:#dc2626;}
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
      <a href="/libraryms/issues.php">ইস্যু / রিটার্ন</a>
      <?php if (isAdmin()): ?><a href="/libraryms/book_requests.php" style="background:#eff6ff;color:#2563eb;">বই রিকোয়েস্ট</a><?php endif; ?>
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
<h1>সদস্য ম্যানেজমেন্ট</h1>
<?php if (isAdmin()): ?>
<a href="javascript:void(0)" class="btn btn-primary" onclick="document.querySelector('form.delete-all').submit();">সকল সদস্যদের ডিলেট করুন</a>
<form method="POST" class="delete-all" style="display:none;">
<input type="hidden" name="action" value="delete_all_confirm">
<input type="hidden" name="confirm_delete_all" value="yes">
</form>
<?php endif; ?>
</div>
<table class="table">
<thead><tr><th>Unique ID</th><th>নাম</th><th>ইমেইল</th><th>ফোন</th><th>ঠিকানা</th><th>স্ট্যাটাস</th><th>রিমার্কস</th><th>এ্যাকশন</th></tr></thead>
<tbody>
<?php foreach ($members as $m): ?>
<tr>
<td><?= htmlspecialchars($m['unique_id'] ?? 'N/A') ?></td>
<td><?= htmlspecialchars($m['name']) ?></td>
<td><?= htmlspecialchars($m['email']) ?></td>
<td><?= htmlspecialchars($m['phone'] ?? '-') ?></td>
<td><?= htmlspecialchars($m['address'] ?? '-') ?></td>
<td>
  <span class="badge <?= (int)$m['is_active'] === 1 ? 'badge-active' : 'badge-inactive' ?>">
    <?= (int)$m['is_active'] === 1 ? 'সক্রিয়' : 'নিষ্ক্রিয়' ?>
  </span>
</td>
<td>
  <?php if ($m['remarks']): ?>
    <span style="font-size:0.85rem;color:#6b7280;"><?= htmlspecialchars($m['remarks']) ?></span>
  <?php else: ?>
    <span class="text-muted">কোন রিমার্কস নেই</span>
  <?php endif; ?>
</td>
<td>
<?php if (isAdmin()): ?>
<form method="POST" style="display:inline-block; margin-right:0.5rem;">
<input type="hidden" name="member_id" value="<?= $m['id'] ?>">
<input type="hidden" name="action" value="delete">
<button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this member?');">Delete</button>
</form>
<form method="POST" style="display:inline-block; margin-right:0.5rem;">
<input type="hidden" name="member_id" value="<?= $m['id'] ?>">
<input type="hidden" name="is_active" value="0">
<button type="submit" name="action" value="deactivate" class="btn btn-danger btn-sm" onclick="return confirm('এ সদস্যপের স্ট্যাটাস নিষ্ক্রিয় করতে চান?');">নিষ্ক্রিয় করুন</button>
</form>
<form method="POST" style="display:inline-block;">
<input type="hidden" name="member_id" value="<?= $m['id'] ?>">
<input type="hidden" name="is_active" value="1">
<button type="submit" name="action" value="activate" class="btn btn-success btn-sm" onclick="return confirm('এ সদস্যপের স্ট্যাটাস সক্রিয় করতে চান?');">সক্রিয় করুন</button>
</form>
<a href="/libraryms/members_edit.php?id=<?= $m['id'] ?>" class="btn btn-outline btn-sm">এডিট</a>
<?php else: ?>
<span class="text-muted">আপনার নিজের প্রোফাইল</span>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
<?php if (!$members): ?><tr><td colspan="7">কোন সদস্য পাওয়া যায়নি।</td></tr><?php endif; ?>
</tbody>
</table>
</main>
<footer class="footer"><div class="container"><p>&copy; 2026 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</p></div></footer>
</body>
</html>