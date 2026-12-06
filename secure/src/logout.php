<?php
session_start();
session_unset();
setcookie(session_name(), '', time() - 3600, '/');
session_destroy();
header('Cache-Control: no-store');
header('Location: index.php');
exit;
