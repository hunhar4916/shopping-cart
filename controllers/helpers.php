<?php
// Shared helpers for formatting and input validation.

// Formats a number as money, e.g. 1234.5 -> "$1,234.50"
function money($amount): string {
    return '$' . number_format((float)$amount, 2);
}

// Escapes text before printing it in HTML.
function e($text): string {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

// Reads a whole-number field from a submitted form. Returns null if missing or invalid.
function postInt(string $field, int $min = 0): ?int {
    $value = filter_input(INPUT_POST, $field, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min]]);
    if ($value === null || $value === false) {
        $value = isset($_POST[$field]) ? filter_var(trim($_POST[$field]), FILTER_VALIDATE_INT, ['options' => ['min_range' => $min]]) : false;
    }
    return ($value === false || $value === null) ? null : (int)$value;
}

// Stores a one-time message to show after a redirect.
function flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function takeFlash(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function redirect(string $page): void {
    header('Location: index.php?page=' . urlencode($page));
    exit;
}