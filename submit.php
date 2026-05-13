<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?status=error&message=' . urlencode('Invalid request method.'));
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $subject === '' || $message === '') {
    header('Location: index.php?status=error&message=' . urlencode('All fields are required.'));
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.php?status=error&message=' . urlencode('Please enter a valid email address.'));
    exit;
}

try {
    $pdo = getDatabaseConnection();
    $statement = $pdo->prepare(
        'INSERT INTO contacts (name, email, subject, message) VALUES (:name, :email, :subject, :message)'
    );
    $statement->execute([
        ':name' => $name,
        ':email' => $email,
        ':subject' => $subject,
        ':message' => $message,
    ]);

    header('Location: index.php?status=success&message=' . urlencode('Message saved successfully.'));
    exit;
} catch (PDOException $exception) {
    header('Location: index.php?status=error&message=' . urlencode('Database error: ' . $exception->getMessage()));
    exit;
}
