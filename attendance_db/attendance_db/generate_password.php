<?php
$password = "pass123";
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "Generated hash for 'pass123': " . $hash;
?>