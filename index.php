<?php
require 'config.php';
$pdo = db();
// স্লাইডারের জন্য বইয়ের তালিকা (ইমেজ আছে তাদের শুধু)
$books = $pdo->query("SELECT * FROM books WHERE image != '' AND image IS NOT NULL ORDER BY id DESC LIMIT 10")->fetchAll();
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>হোম | লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</title>
<style>
* {box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,Helvetica,sans-serif;background:#f8fafc;color:#1f2937;line-height:1.6;}
.navbar{background:#fff;border-bottom:1px solid #e5e7eb;position:sticky;top:0;z-index:100;}
.nav-inner{max-width:1100px;margin:0 auto;padding:0.75rem 1rem;display:flex;align-items:center;justify-content:space-between;gap:0.5rem;overflow-x:auto;}
.logo{font-size:1.25rem;font-weight:700;color:#2563eb;text-decoration:none;}
.nav-links{display:flex;gap:0.25rem;}
.nav-links a{padding:0.4rem 0.75rem;text-decoration:none;color:#374151;border-radius:6px;font-size:0.9rem;}
.nav-links a:hover{background:#eff6ff;color:#2563eb;}
.main{max-width:1100px;margin:0 auto;padding:0 1.5rem;}
.hero{padding:2rem 0;}
.login-btn{display:inline-block;background:#2563eb;color:#fff;padding:0.6rem 1.5rem;border-radius:6px;text-decoration:none;font-weight:600;margin-bottom:2rem;}
.login-btn:hover{background:#1d4ed8;}
.slider{position:relative;max-width:900px;margin:0 auto;overflow:hidden;border-radius:10px;border:1px solid #e5e7eb;box-shadow:0 4px 6px rgba(0,0,0,0.1);}
.slide{display:none;text-align:center;padding:1rem;}
.slide.active{display:block;}
.slide img{max-width:100%;max-height:400px;object-fit:cover;border-radius:8px;}
.slide h3{margin-top:1rem;font-size:1.25rem;color:#1f2937;}
.slide p{color:#6b7280;font-size:0.95rem;}
.dots{text-align:center;margin-top:0.5rem;}
.dots span{display:inline-block;width:10px;height:10px;border-radius:50%;background:#e5e7eb;margin:0 4px;cursor:pointer;}
.dots span.active{background:#2563eb;}
.footer{border-top:1px solid #e5e7eb;background:#fff;padding:1rem 1.5rem;text-align:center;font-size:0.85rem;color:#6b7280;margin-top:2rem;}
</style>
</head>
<body>
<header class="navbar">
  <div class="nav-inner">
    <a href="/" class="logo">📚 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম</a>
    <nav class="nav-links">
      <a href="/libraryms/login.php">লগইন</a>
      <a href="/libraryms/register.php">নিবন্ধন</a>
    </nav>
  </div>
</header>
<main class="main">
  <div class="hero">
    <div class="slider">
      <?php if ($books): ?>
      <?php $first = true; foreach ($books as $b): ?>
      <div class="slide <?= $first ? 'active' : '' ?>">
        <?php if ($b['image']): ?>
        <img src="/libraryms/uploads/<?= $b['image'] ?>" alt="<?= htmlspecialchars($b['title']) ?>">
        <?php else: ?>
        <div style="width:100%;height:400px;background:#e5e7eb;display:flex;align-items:center;justify-content:center;border-radius:8px;">
          <span class="text-muted">কভার ছবি নেই</span>
        </div>
        <?php endif; ?>
        <h3><?= htmlspecialchars($b['title']) ?></h3>
        <p><?= htmlspecialchars($b['author']) ?> | ISBN: <?= htmlspecialchars($b['isbn']) ?></p>
      </div>
      <?php $first = false; endforeach; ?>
      <?php else: ?>
      <div class="slide active">
        <div style="width:100%;height:400px;background:#e5e7eb;display:flex;align-items:center;justify-content:center;border-radius:8px;">
          <span class="text-muted">কোন বই পাওয়া যায়নি</span>
        </div>
        <h3>কোন বই নেই</h3>
        <p>ডাটাবেসে বই যোগ হলে এখানে দেখাবে</p>
      </div>
      <?php endif; ?>
    </div>
    <div class="dots">
      <?php if ($books): ?>
      <?php $i = 0; foreach ($books as $b): ?>
      <span class="<?= $i === 0 ? 'active' : '' ?>" onclick="showSlide(<?= $i ?>)"></span>
      <?php $i++; endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

<div class="dev-section" style="padding:2rem 0;text-align:center;background:#f8fafc;border-top:1px solid #e5e7eb;">
<!--<h2 style="font-size:1.25rem;color:#1f2937;margin-bottom:0.5rem;">Developed by : </h2>-->
<p style="font-size:1rem;color:#374151;">Developed by : </h2>
<p style="font-size:1rem;color:#374151;">Md. Fahad Bin Aziz (230312015) <br> Maruf Billah (230312012)</p>
</div>
</main>
<footer class="footer"><div class="container"><p>&copy; 2026 লাইব্রেরী ম্যানেজমেন্ট সিস্টেম | Waterfall Model</p></div></footer>
<script>
let slideIndex = 0;
const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dots span');
function showSlide(n) {
  slides.forEach(s => s.classList.remove('active'));
  dots.forEach(d => d.classList.remove('active'));
  slides[n].classList.add('active');
  dots[n].classList.add('active');
  slideIndex = n;
}
function nextSlide() {
  slideIndex = (slideIndex + 1) % slides.length;
  showSlide(slideIndex);
}
setInterval(nextSlide, 4000);
</script>
</body>
</html>
