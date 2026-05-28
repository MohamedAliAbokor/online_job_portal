<?php
/**
 * Job Portal - Database Setup Script
 * Run this script once to verify database setup
 * 
 * Usage: Access this file in browser or run via command line
 * Example: php setup.php
 */

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== Job Portal Database Setup Verification ===\n\n";

// Database credentials
$host = 'localhost';
$user = 'root';
$pass = '';
$database = 'job_portal';

// Try to connect
echo "1. Testing database connection...\n";
try {
    $conn = new mysqli($host, $user, $pass, $database);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error . "\n");
    }
    
    echo "✓ Connected successfully!\n\n";
    
    // Check tables
    echo "2. Checking database tables...\n";
    
    $tables = [
        'users',
        'jobs',
        'job_applications',
        'saved_jobs',
        'employer_details',
        'jobseeker_profiles',
        'messages',
        'audit_logs'
    ];
    
    $missing_tables = [];
    
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result->num_rows > 0) {
            echo "✓ Table '$table' exists\n";
        } else {
            echo "✗ Table '$table' missing\n";
            $missing_tables[] = $table;
        }
    }
    
    if (empty($missing_tables)) {
        echo "\n✓ All required tables found!\n";

        // Check for password reset columns on existing users table
        echo "\n3. Verifying password reset columns...\n";
        $requiredColumns = [
            'password_reset_token' => "VARCHAR(255) DEFAULT NULL",
            'password_reset_expires' => "DATETIME DEFAULT NULL"
        ];

        foreach ($requiredColumns as $column => $definition) {
            $columnResult = $conn->query("SHOW COLUMNS FROM users LIKE '$column'");
            if ($columnResult && $columnResult->num_rows === 0) {
                echo "- Adding missing column '$column'... ";
                if ($conn->query("ALTER TABLE users ADD COLUMN $column $definition")) {
                    echo "OK\n";
                } else {
                    echo "FAILED ({$conn->error})\n";
                }
            } else {
                echo "- Column '$column' exists\n";
            }
        }
    } else {
        echo "\n✗ Missing tables: " . implode(', ', $missing_tables) . "\n";
        echo "Please import database.sql to create missing tables.\n";
    }
    
    echo "\n4. Checking table row counts...\n";
    
    $tables_info = [
        'users' => 'User Accounts',
        'jobs' => 'Job Postings',
        'job_applications' => 'Applications',
        'saved_jobs' => 'Saved Jobs'
    ];
    
    foreach ($tables_info as $table => $label) {
        $result = $conn->query("SELECT COUNT(*) as count FROM $table");
        if ($result) {
            $row = $result->fetch_assoc();
            echo "  $label: " . $row['count'] . "\n";
        }
    }
    
    echo "\n4. Checking folders...\n";
    
    $folders = [
        'uploads' => 'User uploads directory',
        'config' => 'Configuration directory',
        'css' => 'CSS directory',
        'js' => 'JavaScript directory',
        'api' => 'API directory'
    ];
    
    foreach ($folders as $folder => $description) {
        if (is_dir($folder)) {
            echo "✓ $description exists\n";
        } else {
            echo "✗ $description missing\n";
        }
    }
    
    echo "\n5. Checking file permissions...\n";
    
    if (is_writable('uploads')) {
        echo "✓ Uploads folder is writable\n";
    } else {
        echo "✗ Uploads folder is not writable (chmod 755 needed)\n";
    }
    
    if (is_readable('config/db.php')) {
        echo "✓ Database config file is readable\n";
    } else {
        echo "✗ Database config file is not readable\n";
    }
    
    echo "\n=== Setup Verification Complete ===\n";
    echo "\nSetup Status: ";
    
    if (empty($missing_tables) && is_writable('uploads')) {
        echo "✓ READY TO USE!\n";
    } else {
        echo "⚠ NEEDS ATTENTION\n";
        if (!empty($missing_tables)) {
            echo "  - Import database.sql\n";
        }
        if (!is_writable('uploads')) {
            echo "  - Fix uploads folder permissions\n";
        }
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

echo "\nFor more information, see README.md or QUICKSTART.md\n";
?>
