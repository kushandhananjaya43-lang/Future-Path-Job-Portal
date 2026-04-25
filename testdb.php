<?php
require_once 'config.php';

if ($conn) {
    echo "<h1>Connection Status: Success!</h1>";
    echo "The Backend is now successfully connected to the Database.";
} else {
    echo "Connection failed.";
}
?>