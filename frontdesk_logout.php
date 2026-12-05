<?php
// frontdesk_logout.php
session_start();
unset($_SESSION['frontdesk_logged_in']);
header("Location: frontdesk_login.php");
exit;
?>
