<?php
require_once __DIR__ . '/config/config.php';

try {
    // Create Users table (for admin login)
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL UNIQUE,
        password TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Create Plans table
    $pdo->exec("CREATE TABLE IF NOT EXISTS plans (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        duration_months INTEGER NOT NULL,
        price REAL NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // Create Members table
    $pdo->exec("CREATE TABLE IF NOT EXISTS members (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        first_name TEXT NOT NULL,
        last_name TEXT NOT NULL,
        email TEXT UNIQUE,
        phone TEXT NOT NULL,
        join_date DATE NOT NULL,
        plan_id INTEGER,
        status TEXT DEFAULT 'Active',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (plan_id) REFERENCES plans(id)
    )");

    // Check if admin exists, if not, create one
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = 'admin'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $password_hashed = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES ('admin', ?)");
        $stmt->execute([$password_hashed]);
        echo "Default admin user created. Username: admin, Password: admin123\n";
    }

    // Insert default plans if none exist
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM plans");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO plans (name, duration_months, price) VALUES ('Monthly', 1, 50.00)");
        $pdo->exec("INSERT INTO plans (name, duration_months, price) VALUES ('Quarterly', 3, 135.00)");
        $pdo->exec("INSERT INTO plans (name, duration_months, price) VALUES ('Yearly', 12, 500.00)");
        echo "Default plans created.\n";
    }

    echo "Database initialized successfully.\n";

} catch (PDOException $e) {
    die("Error initializing database: " . $e->getMessage());
}
