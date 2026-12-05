<?php
// company_logout.php
session_start();
unset($_SESSION['company_id']);
unset($_SESSION['company_name']);
session_destroy();
header("Location: company_login.php");
exit;
?>
