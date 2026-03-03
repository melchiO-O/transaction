<?php
ob_start(); // Buffer output so headers can always be sent

/**
 * Checks if a value is empty (null, empty string, or whitespace-only).
 */
function isEmpty($value): bool {
    return !isset($value) || trim((string)$value) === '';
}

/**
 * Validates that a number is non-negative (>= 0).
 */
function validateNumber($value): bool {
    return is_numeric($value) && (float)$value > 0;
}

/**
 * Computes total = price * quantity.
 */
function computeTotal($price, $qty): float {
    return (float)$price * (float)$qty;
}

/**
 * Redirects to a given page and exits.
 */
function redirectTo(string $page): void {
    ob_end_clean(); // Discard any buffered output before redirecting
    header("Location: $page");
    exit;
}