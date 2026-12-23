<?php
require 'config.php';
requireAdmin();
$id = $_POST['id'] ?? 0;
$pdo = db();
// ইস্যু করা বই ডিলিট করা যাবে না
$stmt = $pdo->prepare("SELECT 1 FROM issues WHERE book_id = ? AND status = 'issued'");
$stmt->execute([$id]);
if ($stmt->fetchColumn()) {
    flash('error', 'এই বইটি বর্তমানে ইস্যুড, ডিলিট করা যাবে না।');
    redirect('/libraryms/books.php');
}
$pdo->prepare("DELETE FROM books WHERE id = ?")->execute([$id]);
flash('success', 'বইটি ডিলিট করা হয়েছে।');
redirect('/libraryms/books.php');
?>
