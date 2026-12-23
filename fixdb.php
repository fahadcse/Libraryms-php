<?php
$pdo = new PDO('sqlite:C:\xampp\htdocs\Libraryms\library.db');
$pdo->exec("UPDATE issues SET member_id = 1 WHERE member_id = 2");
echo "Fixed!\n";
$issues = $pdo->query("SELECT id, member_id FROM issues")->fetchAll(PDO::FETCH_ASSOC);
print_r($issues);
?>