# PHP MySQL Contact Form

A small demo project that shows how a plain PHP form can save contact messages into a MySQL database using PDO prepared statements.

## Screenshots

### Contact Form

![Contact form page](screenshots/Form-Page.png)

### Saved Messages

![Saved messages page](screenshots/Saved-Messages.png)

## What It Does

- Displays a contact form with name, email, subject, and message fields.
- Validates required fields and email format on submit.
- Saves valid submissions to a MySQL `contacts` table.
- Displays recent submissions on a separate messages page.
- Redirects back to the form with success or error feedback.
- Uses a simple config file for database connection settings.

## Tech Stack

- PHP
- MySQL
- PDO
- HTML
- CSS

## Project Structure

```text
.
├── css/
│   └── style.css
├── includes/
│   ├── config.php
│   └── db.php
├── screenshots/
│   ├── Form-Page.png
│   └── Saved-Messages.png
├── database.sql
├── index.php
├── messages.php
├── submit.php
└── README.md
```

## Database Setup

Start MySQL, then import the database schema:

```bash
mysql -u root < database.sql
```

The schema creates a database named `contact_demo` and a table named `contacts`.

You can also run the SQL manually:

```sql
CREATE DATABASE IF NOT EXISTS contact_demo;
USE contact_demo;

CREATE TABLE IF NOT EXISTS contacts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Configuration

Database settings live in `includes/config.php`:

```php
return [
    'host' => '127.0.0.1',
    'port' => 3306,
    'database' => 'contact_demo',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
];
```

Update these values if your local MySQL username, password, host, or database name is different.

## Running Locally

From the project root, start PHP's built-in development server:

```bash
php -S localhost:8080
```

Then open:

```text
http://localhost:8080/index.php
```

To view saved submissions, open:

```text
http://localhost:8080/messages.php
```

## Verifying Submissions

After submitting the form, check the latest saved rows in MySQL:

```bash
mysql -u root
```

```sql
USE contact_demo;

SELECT id, name, email, subject, message, created_at
FROM contacts
ORDER BY id DESC
LIMIT 5;
```

## Security Notes

- Form values are inserted with PDO prepared statements to reduce SQL injection risk.
- Output messages are escaped with `htmlspecialchars()` before rendering.
- This is a learning demo. In a production app, database credentials should come from environment variables instead of a committed config file.
