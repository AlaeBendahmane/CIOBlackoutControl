<?php
// Run once, then DELETE this file from the server.
require_once __DIR__ . '/../includes/bootstrap.php';
$count = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
// if ($count > 0) exit('An admin account already exists. Delete setup_admin.php now.');
$username = 'its';
$password = 'Test123';
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
$stmt->execute([$username, $hash]);
echo 'Admin created. Username: ' . $username . '| Temporary password: ' . $password . ' <br>Sign in and change the password immediately. Delete setup_admin.php now.';
