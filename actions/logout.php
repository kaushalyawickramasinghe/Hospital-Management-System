<?php
// actions/logout.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
session_destroy();
header('Location: /login.php?msg=Logged+out');
exit;
?>