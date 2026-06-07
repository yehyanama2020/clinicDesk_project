<?php

/**
 * Helper Functions
 * ----------------
 * Contains reusable helper functions
 * used across the entire application.
 */


/**
 * Redirect user to another page.
 *
 * @param string $url
 * @return void
 */
function redirect($url)
{
    header("Location: " . $url);
    exit;
}


/**
 * Sanitize output to prevent XSS attacks.
 *
 * @param string|null $value
 * @return string
 */
function sanitize($value)
{
    return htmlspecialchars(
        trim($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}


/**
 * Format date to readable format.
 *
 * Example:
 * 2025-07-01
 * =>
 * 01 Jul 2025
 *
 * @param string $date
 * @return string
 */
function formatDate($date)
{
    return date('d M Y', strtotime($date));
}


/**
 * Format time to readable format.
 *
 * Example:
 * 14:30:00
 * =>
 * 02:30 PM
 *
 * @param string $time
 * @return string
 */
function formatTime($time)
{
    return date('h:i A', strtotime($time));
}