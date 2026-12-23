<?php
require 'config.php';
if (currentUser()) redirect('/libraryms/dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    if (!$name || !$email || !$username || !$password) {
        $error = 'সব পূরণ করুন।';
    } else {
        try {
            $pdo = db();
            $hash = password_hash($password, PASSWORD_DEFAULT);
            // ইউনিক আইডি জেনারেট (USER-তে পেfixed ফরম্যাটে)
            $uniqueId = 'USER-' . date('YmdHis') . rand(100, 999);
            //Duplicate check korte chai (optional but good practice)
            $check = $pdo->prepare("SELECT * FROM users WHERE unique_id = ?");
            $check->execute([$uniqueId]);
            if ($check->fetch()) {
                //র complainedly uncommon scenario, just regenerate
                $uniqueId = 'USER-' . date('YmdHis') . rand(1000, 9999);
            }
            $pdo->prepare("INSERT INTO users (username, password_hash, role, unique_id) VALUES (?, ?, 'user', ?)")
                ->execute([$username, $hash, $uniqueId]);
            $userId = $pdo->lastInsertId();
            $pdo->prepare("INSERT INTO members (name, email, phone, address, is_active, user_id) VALUES (?, ?, ?, ?, 1, ?)")
                ->execute([$name, $email, $phone, $address, $userId]);
            flash('success', 'নিবন্ধন সফল হয়েছে। unique_id: ' . $uniqueId . ' এভাবে রেকর্ড করুন।');
            redirect('/libraryms/login.php');
        } catch (Exception $e) {
            $error = 'এই ইউজারনেম বা ইমেইল ইতিমধ্যে নিবন্ধিত।';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>নিবন্ধন | লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</title>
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
.card{background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:2rem;margin:2rem auto;max-width:500px;box-shadow:0 1px 3px rgba(0,0,0,0.08);}
.card h2{text-align:center;margin-bottom:1rem;font-size:1.25rem;}
.form-group{margin-bottom:1rem;}
.form-group label{display:block;margin-bottom:0.4rem;font-weight:600;font-size:0.95rem;color:#374151;}
.form-group input,.form-group textarea{width:100%;padding:0.55rem 0.75rem;border:1px solid #e5e7eb;border-radius:6px;font-size:1rem;}
.btn{padding:0.55rem 1rem;border:none;border-radius:6px;font-size:0.95rem;font-weight:500;cursor:pointer;text-decoration:none;font-family:inherit;}
.btn-primary{background:#2563eb;color:#fff;width:100%;}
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
  </div>
</header>
<main class="main">
<?php if ($error): ?>
<div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<div class="card">
<h2>ইউজার নিবন্ধন</h2>
<form method="POST">
<div class="form-group"><label>পূর্ণ নাম</label><input type="text" name="name" required></div>
<div class="form-group"><label>ইমেইল</label><input type="email" name="email" required></div>
<div class="form-group"><label>ফোন</label><input type="text" name="phone"></div>
<div class="form-group"><label>ঠিকানা</label><textarea name="address"></textarea></div>
<div class="form-group"><label>ইউজারনেম</label><input type="text" name="username" required></div>
<div class="form-group"><label>পাসওয়ার্ড</label><input type="password" name="password" required></div>
<button type="submit" class="btn btn-primary">নিবন্ধন করুন</button>
</form>
<p style="text-align:center;margin-top:1rem;font-size:0.9rem;">
অ্যাকাউন্ট আছে? <a href="/libraryms/login.php" class="btn btn-outline btn-sm">লগইন করুন</a> | <a href="/libraryms/index.php" class="btn btn-outline btn-sm">হোম</a>
</p>
</div>
</main>
<footer class="footer"><div class="container"><p>&copy; 2026 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম | Waterfall Model</p></div></footer>
</body>
</html>
