<?php
$mysqli = new mysqli('localhost', 'root', '', 'moodgenre');
$hash = password_hash('ryancahadmin', PASSWORD_DEFAULT);
$stmt = $mysqli->prepare("UPDATE users SET password = ? WHERE email = 'admin@moodgenre.com'");
$stmt->bind_param('s', $hash);
$stmt->execute();
echo "Admin password updated to 'ryancahadmin'. Rows affected: " . $stmt->affected_rows;
