<?php
require 'config.php';
$pdo = db();

// Enable foreign keys
$pdo->exec("PRAGMA foreign_keys = ON");

// Test 1: Try inserting issue with invalid member_id
echo "Test 1: Insert with invalid member_id (999)\n";
try {
    $pdo->exec("INSERT INTO issues (book_id, member_id, due_date, status) VALUES (1, 999, DATE('now', '+14 days'), 'issued')");
    echo "FAIL: Insert with invalid member_id succeeded (should have failed)\n";
} catch (Exception $e) {
    echo "PASS: Insert with invalid member_id failed: " . $e->getMessage() . "\n";
}

// Test 2: Insert issue with valid member_id
echo "\nTest 2: Insert with valid member_id (1 - Fahad)\n";
try {
    $pdo->exec("INSERT INTO issues (book_id, member_id, due_date, status) VALUES (1, 1, DATE('now', '+14 days'), 'issued')");
    echo "PASS: Insert with valid member_id succeeded\n";
    // Clean up
    $pdo->exec("DELETE FROM issues WHERE member_id = 1 AND book_id = 1");
} catch (Exception $e) {
    echo "FAIL: Insert with valid member_id failed: " . $e->getMessage() . "\n";
}

// Test 3: Verify existing data integrity
echo "\nTest 3: Check existing issues for invalid member references\n";
$invalid = $pdo->query("
    SELECT i.id FROM issues i
    LEFT JOIN members m ON i.member_id = m.id
    WHERE m.id IS NULL
")->fetchAll(PDO::FETCH_COLUMN);
if (empty($invalid)) {
    echo "PASS: No invalid member references found\n";
} else {
    echo "FAIL: " . implode(", ", $invalid) . " issues have invalid member_id\n";
}

echo "\nAll foreign key tests completed.\n";
?>