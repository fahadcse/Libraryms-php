<?php
require 'config.php';
requireAdmin();
$id = $_POST['id'] ?? 0;
$pdo = db();
$stmt = $pdo->prepare("SELECT * FROM issues WHERE id = ? AND status = 'issued'");
    $stmt->execute([$id]);
    $issue = $stmt->fetch();
if (!$issue) {
    flash('error', 'এই ইস্যু ইতিমধ্যে ফেরত আনা হয়েছে।');
    redirect('/libraryms/issues.php');
}
$returnDate = date('Y-m-d H:i:s');
$due = new DateTime($issue['due_date']);
$now = new DateTime();
$fine = 0;
$status = 'returned';
if ($now > $due) {
    $overdueDays = $now->diff($due)->days;
    $fine = $overdueDays * 5;
    $status = 'overdue';
}
$pdo->beginTransaction();
$pdo->prepare("UPDATE issues SET return_date = ?, status = ?, fine = ? WHERE id = ?")
    ->execute([$returnDate, $status, $fine, $id]);
$pdo->prepare("UPDATE books SET available_copies = available_copies + 1 WHERE id = ?")
    ->execute([$issue['book_id']]);
$pdo->commit();
flash('success', "বই ফেরত আনা হয়েছে। জরিমানা: ৳$fine");
redirect('/libraryms/issues.php');
?>
