<?php
session_start();
session_unset();
session_destroy();

// arahkan ke login.php dengan parameter pesan=logout
header("Location: index.php?pesan=logout");
exit;
?>
