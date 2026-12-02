<?php

header('Content-Type: application/json');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) &&
                $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

require_once 'db.php';

// Read JSON request
$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    $data = [];
}

// Get API endpoint
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// 1. REGISTER API
if ($method === 'POST' && $path === '/register') {

    $username = trim($data['username'] ?? '');
    $password = $data['password'] ?? '';

    if ($username === '' || strlen($password) < 8) {
        http_response_code(400);

        echo json_encode([
            "message" => "Username required and password must be at least 8 characters"
        ]);

        exit;
    }

    // Check existing user
    $check = $pdo->prepare(
        "SELECT id FROM users WHERE username = ?"
    );

    $check->execute([$username]);

    if ($check->fetch()) {

        http_response_code(409);

        echo json_encode([
            "message" => "Username already exists"
        ]);

        exit;
    }

    // Hash password
    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Insert user
    $stmt = $pdo->prepare(
        "INSERT INTO users (username, password)
         VALUES (?, ?)"
    );

    $stmt->execute([
        $username,
        $hashedPassword
    ]);

    http_response_code(201);

    echo json_encode([
        "message" => "Registration successful"
    ]);

    exit;
}

// 2. LOGIN API
if ($method === 'POST' && $path === '/login') {

    $username = trim($data['username'] ?? '');
    $password = $data['password'] ?? '';

    $stmt = $pdo->prepare(
        "SELECT id, username, password
         FROM users
         WHERE username = ?"
    );

    $stmt->execute([$username]);

    $user = $stmt->fetch();

    if (!$user || !password_verify(
        $password,
        $user['password']
    )) {

        http_response_code(401);

        echo json_encode([
            "message" => "Invalid username or password"
        ]);

        exit;
    }

    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];

    echo json_encode([
        "message" => "Login successful",
        "user" => [
            "id" => $user['id'],
            "username" => $user['username']
        ]
    ]);

    exit;
}

// 3. PROFILE API
if ($method === 'GET' && $path === '/profile') {

    if (!isset($_SESSION['user_id'])) {

        http_response_code(401);

        echo json_encode([
            "message" => "Please login first"
        ]);

        exit;
    }

    echo json_encode([
        "message" => "User authenticated",
        "user" => [
            "id" => $_SESSION['user_id'],
            "username" => $_SESSION['username']
        ]
    ]);

    exit;
}

// 4. LOGOUT API
if ($method === 'POST' && $path === '/logout') {

    $_SESSION = [];

    session_destroy();

    echo json_encode([
        "message" => "Logout successful"
    ]);

    exit;
}

// Unknown endpoint
http_response_code(404);

echo json_encode([
    "message" => "API endpoint not found"
]);

