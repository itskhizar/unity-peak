<?php
/**
 * UNITY PEAK - Admin Authorization & Bootstrap Guard
 */
if (!ob_get_level()) {
    ob_start();
}

require_once __DIR__ . '/../include/classes/session.php';
require_once __DIR__ . '/../include/functions.php';

// Authorization Guard
if (!$session->logged_in || !$session->isAdmin()) {
    if (ob_get_level()) {
        ob_end_clean();
    }
    header("Location: login.php?msg=auth_required");
    exit;
}

$admin_user = $session->username;
