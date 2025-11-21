<?php
$plain_password = 'vinix7_test_password'; 
$hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

echo "Password Plaintext: " . htmlspecialchars($plain_password) . "<br><br>";
echo "Hash yang dihasilkan: <br><strong>" . htmlspecialchars($hashed_password) . "</strong>";
?>