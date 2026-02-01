<?php
// public/seed_users.php
require_once '../config/db.php';

try {
    $users = [
        [
            'username' => 'admin',
            'email' => 'admin@gourmethaven.com',
            'password' => 'password123',
            'role' => 'admin'
        ],
        [
            'username' => 'user',
            'email' => 'user@gourmethaven.com',
            'password' => 'password123',
            'role' => 'user'
        ]
    ];

    foreach ($users as $u) {
        // Check if exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$u['username']]);

        if ($stmt->fetch()) {
            echo "<p>User <strong>{$u['username']}</strong> already exists.</p>";
        } else {
            // Create
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $hashed = password_hash($u['password'], PASSWORD_DEFAULT);
            $stmt->execute([$u['username'], $u['email'], $hashed, $u['role']]);
            echo "<p style='color:green'>Created user <strong>{$u['username']}</strong> (Password: {$u['password']})</p>";
        }
    }

    echo "<br><a href='login.php'>Go to Login</a>";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>