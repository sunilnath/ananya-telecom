<?php
// includes/db.php

// Apne database details yahan update karein
$host = 'localhost';
$dbname = 'ananya';
$username = 'ananya';
$password = 'ananya';

try {
    // PDO connection banate hain
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Error mode set karte hain
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Fetch mode associative rakhte hain
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    // Agar connection fail ho jaye toh error dikhayega
    die("Database Connection Failed: " . $e->getMessage());
}

/**
 * Website ki settings fetch karne ka function
 */
function getSiteSettings($pdo) {
    try {
        $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
        // PDO::FETCH_KEY_PAIR key-value pair array return karta hai
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    } catch(PDOException $e) {
        // Agar table na ho toh empty array return karega
        return [];
    }
}
?>