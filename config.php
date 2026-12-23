<?php
// config.php - ডাটাবেস কানেকশন ও সেশন শুরু
session_start();
define('DB_PATH', __DIR__ . '/library.db');
define('UPLOAD_DIR', __DIR__ . '/uploads');
define('BASE_URL', 'http://127.0.0.1:8000');
// ডাটাবেস ফাংশন 
function db() {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('sqlite:' . DB_PATH);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // SQLite-তেforeign key 지원 নিশ্চিত করুন
        $pdo->exec("PRAGMA foreign_keys = ON");
    }
    return $pdo;
}
// ফ্ল্যাশ মেসেজ
function flash($key, $value = null) {
    if ($value === null) {
        $val = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $val;
    }
    $_SESSION['flash'][$key] = $value;
}
// রিডাইরেক্ট
function redirect($url) {
    header("Location: $url");
    exit;
}
// ছবি আপলোড ফোল্ডার তৈরি
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}
// ডাটাবেস টেবিল তৈরি
function initDb() {
    $pdo = db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS books (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        author TEXT NOT NULL,
        isbn TEXT UNIQUE NOT NULL,
        category TEXT,
        total_copies INTEGER DEFAULT 1,
        available_copies INTEGER DEFAULT 1,
        image TEXT,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS members (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT UNIQUE NOT NULL,
        phone TEXT,
        address TEXT,
        membership_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        is_active INTEGER DEFAULT 1,
        remarks TEXT
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS issues (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        book_id INTEGER NOT NULL,
        member_id INTEGER NOT NULL,
        issue_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        due_date TIMESTAMP NOT NULL,
        return_date TIMESTAMP,
        fine REAL DEFAULT 0,
        status TEXT DEFAULT 'issued',
        FOREIGN KEY (book_id) REFERENCES books(id),
        FOREIGN KEY (member_id) REFERENCES members(id)
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password_hash TEXT NOT NULL,
        role TEXT NOT NULL DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS book_requests (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        book_id INTEGER NOT NULL,
        user_id INTEGER NOT NULL,
        request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        status TEXT DEFAULT 'pending', -- pending / approved / rejected
        admin_note TEXT,
        processed_at TIMESTAMP,
        FOREIGN KEY (book_id) REFERENCES books(id),
        FOREIGN KEY (user_id) REFERENCES users(id)
    )");
    // ডিফল্ট এডমিন
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = 'admin' LIMIT 1");
    $stmt->execute();
    if (!$stmt->fetch()) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO users (username, password_hash, role) VALUES ('admin', ?, 'admin')")->execute([$hash]);
    }
    // পুরনো ডাটাবেসে remarks কলাম নেই হলে যোগ করুন
    $cols = $pdo->query("PRAGMA table_info(members)")->fetchAll(PDO::FETCH_COLUMN, 1);
    if (!in_array('remarks', $cols)) {
        $pdo->exec("ALTER TABLE members ADD COLUMN remarks TEXT");
    }
    // পুরনো ডাটাবেসে description কলাম নেই হলে যোগ করুন
    $cols = $pdo->query("PRAGMA table_info(books)")->fetchAll(PDO::FETCH_COLUMN, 1);
    if (!in_array('description', $cols)) {
        $pdo->exec("ALTER TABLE books ADD COLUMN description TEXT");
    }
    // পুরনো ডাটাবেসে user_id কলাম নেই হলে যোগ করুন (users-members লিঙ্ক করার জন্য)
    $cols = $pdo->query("PRAGMA table_info(members)")->fetchAll(PDO::FETCH_COLUMN, 1);
    if (!in_array('user_id', $cols)) {
        $pdo->exec("ALTER TABLE members ADD COLUMN user_id INTEGER");
    }
    // পুরনো ডাটাবেসে unique_id কলাম নেই হলে যোগ করুন (নিজের ইউনিক আইডি দেখানোর জন্য)
    $cols = $pdo->query("PRAGMA table_info(users)")->fetchAll(PDO::FETCH_COLUMN, 1);
    if (!in_array('unique_id', $cols)) {
        $pdo->exec("ALTER TABLE users ADD COLUMN unique_id TEXT");
    }
    // ডাটাবেস ইনtegrity চেক:issues টেবিলে member_id valid members-refrence করছে কিনা চেক
    $invalidIssues = $pdo->query("
        SELECT i.id FROM issues i
        LEFT JOIN members m ON i.member_id = m.id
        WHERE m.id IS NULL
    ")->fetchAll(PDO::FETCH_COLUMN, 1);
    if (!empty($invalidIssues)) {
        // লগ বা error লগ করতে পারবেন, হ améli restore আপনার ডাটাবেস
        error_log("Database integrity issue: " . implode(", ", $invalidIssues) . " issues have invalid member_id references");
    }
}
initDb();
// বর্তমান ব্যবহারকারী
function currentUser() {
    return $_SESSION['user'] ?? null;
}
function isAdmin() {
    $u = currentUser();
    return $u && $u['role'] === 'admin';
}
function requireLogin() {
    if (!currentUser()) {
        redirect('/libraryms/login.php');
    }
}
function requireAdmin() {
    if (!isAdmin()) {
        flash('error', 'শুধু এডমিনের অনুমতি আছে।');
        redirect('/libraryms/dashboard.php');
    }
}
?>
