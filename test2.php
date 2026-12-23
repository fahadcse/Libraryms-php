<?php
require 'config.php';
$pdo = db();

// Show all issues
echo "=== ALL ISSUES ===\n";
$issues = $pdo->query("SELECT * FROM issues ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
foreach ($issues as $i) {
    echo "Issue ID: " . $i['id'] . "\n";
    echo "  book_id: " . $i['book_id'] . "\n";
    echo "  member_id: " . $i['member_id'] . "\n";
    echo "  issue_date: " . $i['issue_date'] . "\n";
    echo "  due_date: " . $i['due_date'] . "\n";
    echo "  return_date: " . ($i['return_date'] ?? 'NULL') . "\n";
    echo "  fine: " . $i['fine'] . "\n";
    echo "  status: " . $i['status'] . "\n\n";
}

// Show all members
echo "=== ALL MEMBERS ===\n";
$members = $pdo->query("SELECT * FROM members")->fetchAll(PDO::FETCH_ASSOC);
foreach ($members as $m) {
    echo "Member ID: " . $m['id'] . "\n";
    echo "  name: " . $m['name'] . "\n";
    echo "  is_active: " . $m['is_active'] . "\n\n";
}

// Show all books
echo "=== ALL BOOKS ===\n";
$books = $pdo->query("SELECT * FROM books")->fetchAll(PDO::FETCH_ASSOC);
foreach ($books as $b) {
    echo "Book ID: " . $b['id'] . "\n";
    echo "  title: " . $b['title'] . "\n";
    echo "  total_copies: " . $b['total_copies'] . "\n";
    echo "  available_copies: " . $b['available_copies'] . "\n\n";
}
?>