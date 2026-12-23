<?php
require 'config.php';
if (currentUser()) redirect('/libraryms/dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = db()->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username'], 'role' => $user['role'], 'unique_id' => $user['unique_id'] ?? 'N/A'];
        redirect($_POST['next'] ?? '/libraryms/dashboard.php');
    } else {
        $error = 'ভুল ইউজারনেম বা পাসওয়ার্ড।';
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>লগইন | লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</title>
<style>
* {box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,Helvetica,sans-serif;background:#f8fafc;color:#1f2937;line-height:1.6;}
.navbar{background:#fff;border-bottom:1px solid #e5e7eb;position:sticky;top:0;z-index:100;}
.nav-inner{max-width:1100px;margin:0 auto;padding:0.75rem 1rem;display:flex;align-items:center;justify-content:space-between;gap:0.5rem;overflow-x:auto;}
.logo{font-size:1.25rem;font-weight:700;color:#2563eb;text-decoration:none;}
.nav-links a{padding:0.4rem 0.75rem;text-decoration:none;color:#374151;border-radius:6px;font-size:0.9rem;}
.main{max-width:1100px;margin:2rem auto;padding:0 1.5rem;}
.alert{padding:0.75rem 1rem;border-radius:6px;margin-bottom:1rem;font-size:0.95rem;}
.alert-error{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;}
.card{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:2rem;margin:2rem auto;max-width:400px;box-shadow:0 1px 3px rgba(0,0,0,0.08);}
.card h2{text-align:center;margin-bottom:1rem;font-size:1.25rem;}
.form-group{margin-bottom:1rem;}
.form-group label{display:block;margin-bottom:0.4rem;font-weight:600;font-size:0.95rem;color:#374151;}
.form-group input{width:100%;padding:0.55rem 0.75rem;border:1px solid #e5e7eb;border-radius:6px;font-size:1rem;}
.btn{padding:0.55rem 1rem;border:none;border-radius:6x;font-size:0.95rem;font-weight:500;cursor:pointer;text-decoration:none;font-family:inherit;}
.btn-primary{background:#2563eb;color:#fff;width:100%;}
.btn-primary:hover{background:#1d4ed8;}
.footer{border-top:1px solid #e5e7eb;background:#fff;padding:1rem 1.5rem;text-align:center;font-size:0.85rem;color:#6b7280;}
</style>
</head>
<body>
<header class="navbar">
  <div class="nav-inner">
    <a href="/" class="logo">📚 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</a>
    <nav class="nav-links">
      <a href="/libraryms/login.php" class="btn btn-outline btn-sm">লগইন</a>
      <a href="/libraryms/register.php" class="btn btn-outline btn-sm">নিবন্ধন</a>
    </nav>
  </div>
</header>
<main class="main">
<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="card">
<h2>লগইন</h2>
<form method="POST">
<div class="form-group"><label>ইউজারনেম</label><input type="text" name="username" required></div>
<div class="form-group"><label>পাসওয়ার্ড</label><input type="password" name="password" required></div>
<input type="hidden" name="next" value="/libraryms/dashboard.php">
<button type="submit" class="btn btn-primary">লগইন করুন</button>
</form>
<p style="text-align:center;margin-top:1rem;font-size:0.9rem;">
<!--ডিফল্ট এডমিন: <b>admin</b> / পাসওয়ার্ড: <b>admin123</b>-->
</p>
</div>
</main>
<footer class="footer"><div class="container"><p>&copy; 2026 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</p></div></footer>
</body>
</html>