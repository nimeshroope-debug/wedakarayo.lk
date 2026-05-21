<?php
session_start();
session_destroy();

// Clear customer login cookie
if (isset($_COOKIE['customer_login'])) {
    setcookie('customer_login', '', time() - 3600, '/');
}

header("Location: index.php");
exit();
?>
