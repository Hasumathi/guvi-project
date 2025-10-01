<?php
// Test database and Redis connections
require_once 'php/config.php';

echo "Testing database connection...\n";
if ($mysqli->connect_error) {
    echo "❌ Database connection failed: " . $mysqli->connect_error . "\n";
} else {
    echo "✅ Database connected successfully!\n";
    
    // Test creating the table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        age INT NULL,
        dob DATE NULL,
        contact VARCHAR(20) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($mysqli->query($sql)) {
        echo "✅ Users table created/verified successfully!\n";
    } else {
        echo "❌ Error creating table: " . $mysqli->error . "\n";
    }
}

echo "\nTesting Redis connection...\n";
try {
    $redis->ping();
    echo "✅ Redis connected successfully!\n";
} catch (RedisException $e) {
    echo "❌ Redis connection failed: " . $e->getMessage() . "\n";
}

$mysqli->close();
?>

