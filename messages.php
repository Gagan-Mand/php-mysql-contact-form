<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';

$messages = [];
$error = null;

try {
    $pdo = getDatabaseConnection();
    $statement = $pdo->query(
        'SELECT id, name, email, subject, message, created_at FROM contacts ORDER BY id DESC LIMIT 20'
    );
    $messages = $statement->fetchAll();
} catch (PDOException $exception) {
    $error = $exception->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved Messages</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="page">
        <section class="card messages-card">
            <div class="top-link">
                <a href="index.php">Back to form</a>
            </div>

            <div class="eyebrow">Saved Messages</div>
            <h1>Recent Contacts</h1>
            <p class="intro">The latest contact form submissions from the MySQL database.</p>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars('Database error: ' . $error, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php elseif (count($messages) === 0): ?>
                <p class="empty-state">No messages have been submitted yet.</p>
            <?php else: ?>
                <div class="message-list">
                    <?php foreach ($messages as $row): ?>
                        <article class="message-item">
                            <div class="message-meta">
                                <span>#<?php echo htmlspecialchars((string) $row['id'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <span><?php echo htmlspecialchars($row['created_at'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>

                            <h2><?php echo htmlspecialchars($row['subject'], ENT_QUOTES, 'UTF-8'); ?></h2>

                            <p class="sender">
                                <?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>
                                &lt;<?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?>&gt;
                            </p>

                            <p><?php echo nl2br(htmlspecialchars($row['message'], ENT_QUOTES, 'UTF-8')); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
