<?php
require 'config.php';
$pdo = db();

// Fix Issue #2: Change member_id from 3 to 1 (Fahad Bin Aziz)
$pdo->exec("UPDATE issues SET member_id = 1 WHERE id = 2");
echo "Fixed: Updated issue #2 member_id from 3 to 1\n";

// Verify the fix
echo "\n=== All Issues After Fix ===\n";
$issues = $pdo->query("
    SELECT i.id, b.title, m.name as member, i.member_id 
    FROM issues i 
    JOIN books b ON i.book_id=b.id 
    JOIN members m ON i.member_id=m.id 
    ORDER BY i.id
")->fetchAll();
foreach ($issues as $i) {
    echo "Issue " . $i['id'] . ": Book [" . $i['title'] . "] -> Member [" . $i['member'] . "] (member_id: " . $i['member_id'] . ")\n";
}

// Also show count by member
echo "\n=== Issues by Member ===\n";
$byMember = $pdo->query("
    SELECT m.name, COUNT(i.id) as count
    FROM issues i
    JOIN members m ON i.member_id = m.id
    GROUP BY i.member_id
")->fetchAll();
foreach ($byMember as $row) {
    echo "Member " . $row['name'] . ": " . $row['count'] . " issued books\n";
}
?>