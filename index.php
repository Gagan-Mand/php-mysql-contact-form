<?php
declare(strict_types=1);

$flash = $_GET['status'] ?? null;
$message = $_GET['message'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP MySQL Contact Form</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="page">
        <section class="card">
            <div class="eyebrow">Demo Project</div>
            <h1>Contact Us</h1>
            <p class="intro">A minimal PHP and MySQL example that stores form submissions in a database.</p>
            <p class="nav-link"><a href="messages.php">View saved messages</a></p>

            <?php if ($flash && $message): ?>
                <div class="alert alert-<?php echo htmlspecialchars($flash, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <form action="submit.php" method="post" class="contact-form">
                <label for="name">Name</label>
                <input id="name" name="name" type="text" maxlength="100" required>

                <label for="email">Email</label>
                <input id="email" name="email" type="email" maxlength="150" required>

                <label for="subject">Subject</label>
                <input id="subject" name="subject" type="text" maxlength="150" required>

                <label for="message">Message</label>
                <textarea id="message" name="message" rows="6" maxlength="2000" required></textarea>

                <button type="submit">Send Message</button>
            </form>
        </section>
    </main>
</body>
</html>
