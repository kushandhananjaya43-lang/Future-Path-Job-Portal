<?php
// This script will show us exactly what the hash should look like
$pass = "admin123";
$newHash = password_hash($pass, PASSWORD_DEFAULT);
echo "Copy this hash: <br><b>" . $newHash . "</b>";
?>