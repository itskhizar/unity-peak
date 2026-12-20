<?php
/**
 * UNITY PEAK - Global Sign Out
 */
require_once __DIR__ . '/include/classes/session.php';
require_once __DIR__ . '/include/functions.php';

$session->logout();
header("Location: login?msg=logged_out");
exit;
