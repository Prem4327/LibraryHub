<?php
session_start();
require __DIR__ . '/../config.php';
date_default_timezone_set(TIMEZONE);

/* ---------- Database ---------- */

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }
    return $pdo;
}

/* ---------- Small helpers ---------- */

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $page): void
{
    header('Location: ' . $page);
    exit;
}

// A success message shown once on the next page.
function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function take_flash(): ?string
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

function today(): string
{
    return date('Y-m-d');
}

function add_days(string $date, int $days): string
{
    return (new DateTime($date))->modify('+' . $days . ' days')->format('Y-m-d');
}

function late_days(string $due, string $returned): int
{
    $dueDate = new DateTime($due);
    $backDate = new DateTime($returned);
    return $backDate > $dueDate ? (int) $dueDate->diff($backDate)->days : 0;
}

/* ---------- Library rules (same as the Java version) ---------- */

function add_book(string $title, string $author): string
{
    $title = trim($title);
    $author = trim($author);
    if ($title === '' || $author === '') {
        throw new RuntimeException('Enter both the book name and the author.');
    }
    db()->prepare('INSERT INTO books (title, author) VALUES (?, ?)')->execute([$title, $author]);
    return 'Book added.';
}

function add_member(string $name, string $phone): string
{
    $name = trim($name);
    if ($name === '') {
        throw new RuntimeException("Enter the member's name.");
    }
    $phone = trim($phone) === '' ? null : trim($phone);
    db()->prepare('INSERT INTO members (name, phone) VALUES (?, ?)')->execute([$name, $phone]);
    return 'Member added.';
}

function issue_book(int $bookId, int $memberId): string
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $book = $pdo->prepare('SELECT available FROM books WHERE book_id = ? FOR UPDATE');
        $book->execute([$bookId]);
        $row = $book->fetch();
        if (!$row) {
            throw new RuntimeException('Choose a book to issue.');
        }
        if ((int) $row['available'] === 0) {
            throw new RuntimeException('This book is already on loan.');
        }

        $member = $pdo->prepare('SELECT member_id FROM members WHERE member_id = ?');
        $member->execute([$memberId]);
        if (!$member->fetch()) {
            throw new RuntimeException('Choose a member to issue to.');
        }

        $issueDate = today();
        $dueDate = add_days($issueDate, LOAN_DAYS);
        $pdo->prepare('INSERT INTO issues (book_id, member_id, issue_date, due_date) VALUES (?, ?, ?, ?)')
            ->execute([$bookId, $memberId, $issueDate, $dueDate]);
        $pdo->prepare('UPDATE books SET available = FALSE WHERE book_id = ?')->execute([$bookId]);

        $pdo->commit();
    } catch (Throwable $ex) {
        $pdo->rollBack();
        throw $ex;
    }
    return 'Book issued. Due date: ' . $dueDate;
}

function return_book(int $bookId): string
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $find = $pdo->prepare(
            'SELECT issue_id, due_date FROM issues WHERE book_id = ? AND return_date IS NULL FOR UPDATE'
        );
        $find->execute([$bookId]);
        $issue = $find->fetch();
        if (!$issue) {
            throw new RuntimeException('This book has no active loan.');
        }

        $today = today();
        $late = late_days($issue['due_date'], $today);
        $fine = $late * FINE_PER_DAY;

        $pdo->prepare('UPDATE issues SET return_date = ?, fine = ? WHERE issue_id = ?')
            ->execute([$today, $fine, $issue['issue_id']]);
        $pdo->prepare('UPDATE books SET available = TRUE WHERE book_id = ?')->execute([$bookId]);

        $pdo->commit();
    } catch (Throwable $ex) {
        $pdo->rollBack();
        throw $ex;
    }
    return 'Returned. Late days: ' . $late . '. Fine: Rs. ' . number_format($fine, 2);
}
