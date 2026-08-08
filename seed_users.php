<?php
/*
 * seed_users.php — Script to seed initial users (hoduser, staffpits, studentpits)
 */
require_once __DIR__ . '/config.php';

$password = 'VjAsvath@123';
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$usersToCreate = [
    [
        'username' => 'hoduser',
        'email' => 'hoduser@pits.edu.in',
        'role' => 'admin'
    ],
    [
        'username' => 'staffpits',
        'email' => 'staffpits@pits.edu.in',
        'role' => 'staff'
    ],
    [
        'username' => 'studentpits',
        'email' => 'studentpits@pits.edu.in',
        'role' => 'collaborator'
    ]
];

// Ensure staff user is added to .staff_users.json
$staffList = get_staff_list();
if (!in_array('staffpits', $staffList, true)) {
    $staffList[] = 'staffpits';
    save_staff_list($staffList);
    echo "Added 'staffpits' to staff list (" . STAFF_USERS_FILE . ").\n";
}

foreach ($usersToCreate as $u) {
    $username = $u['username'];
    $userDir = ensure_user_dir($username);

    $userData = [
        'username'       => $username,
        'email'          => $u['email'],
        'password'       => $hashedPassword,
        'role'           => $u['role'],
        'created'        => date('Y-m-d H:i:s'),
        'email_verified' => true
    ];

    $userFile = $userDir . '/.user';
    if (file_put_contents($userFile, json_encode($userData, JSON_PRETTY_PRINT)) !== false) {
        echo "Successfully created user account: {$username} (Role: {$u['role']}) at {$userFile}\n";
    } else {
        echo "Failed to create user file for {$username}\n";
    }
}

echo "\n--- Summary ---\n";
foreach ($usersToCreate as $u) {
    $username = $u['username'];
    $resolvedRole = get_role($username);
    $exists = user_exists($username) ? 'YES' : 'NO';
    echo "User: {$username} | Role: {$resolvedRole} | User File Exists: {$exists}\n";
}
