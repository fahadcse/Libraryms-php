<?php
require 'config.php';
requireAdmin();
$id = $_POST['id'] ?? 0;
$pdo = db();
// এই সদস্যের ইস্যু করা বই রয়েছে কি না দেখুন
$stmt = $pdo->prepare("SELECT 1 FROM issues WHERE member_id = ? AND status = 'issued'");
$stmt->execute([$id]);
if ($stmt->fetchColumn()) {
    flash('error', 'এই সদস্যের ইস্যু করা বই রয়েছে, ডিলিট করা যাবে না।');
    redirect('/libraryms/members.php');
}
$pdo->prepare("DELETE FROM members WHERE id = ?")->execute([$id]);
flash('success', 'সদস্য ডিলিট করা হয়েছে।');
redirect('/libraryms/members.php');
?>
