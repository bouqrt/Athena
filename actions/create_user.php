<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit;
}

$name = is_string($_POST['name'] ?? null) ? trim($_POST['name']) : '';
$email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
$password = $_POST['password'] ?? null;

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || !is_string($password) || $password === '' || strpos($password, "\0") !== false) {
    http_response_code(422);
    exit('Please provide a name, a valid email and a password.');
}

require_once __DIR__ . '/../config/database.php';

$db = (new Database())->connect();
if (!$db) {
    http_response_code(500);
    exit('Database unavailable.');
}

$role = "member";

$sql = "INSERT INTO user (name, email, password, role)
        VALUES (:name, :email, :password, :role)";

$stmt = $db->prepare($sql);

if (!$stmt || !$stmt->execute([
    ":name" => $name,
    ":email" => $email,
    ":password" => password_hash($password, PASSWORD_DEFAULT),
    ":role" => $role
])) {
    http_response_code(500);
    exit('Could not create user.');
}

echo "User created successfully";
