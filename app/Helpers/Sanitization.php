<?php

namespace App\Helpers;

/**
 * Sanitize input for SQL LIKE queries (prevent wildcard injection)
 */
function sanitize_like(string $input): string
{
    return addcslashes($input, '%_\\');
}

/**
 * Sanitize HTML input (prevent XSS)
 */
function sanitize_html(string $input): string
{
    return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitize email input
 */
function sanitize_email(string $input): string
{
    return filter_var(trim($input), FILTER_SANITIZE_EMAIL);
}

/**
 * Sanitize integer input
 */
function sanitize_int(int $input): int
{
    return (int)$input;
}
