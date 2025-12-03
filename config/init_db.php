<?php
/**
 * Database Auto-Initialization
 * Automatically creates database and seeds data on first access
 */

function initializeDatabase() {
    // Configuration
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $dbname = 'hospital';
    
    try {
        // Set timeout to prevent hanging
        ini_set('default_socket_timeout', 5);
        
        // Connect to MySQL without selecting database
        $conn = new mysqli($host, $username, $password);
        
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        
        // Set connection timeout
        $conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);
        
        // Check if database exists
        $result = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$dbname'");
        
        if ($result->num_rows > 0) {
            // Database already exists
            $conn->close();
            return [
                'status' => 'exists',
                'message' => 'Database already exists'
            ];
        }
        
        // Create database
        if (!$conn->query("CREATE DATABASE `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
            throw new Exception("Error creating database: " . $conn->error);
        }
        
        // Select the database
        $conn->select_db($dbname);
        
        // Read and execute hospital_db.sql
        $sqlFile = __DIR__ . '/../database/hospital_db.sql';
        if (!file_exists($sqlFile)) {
            throw new Exception("SQL file not found: $sqlFile");
        }
        
        $sql = file_get_contents($sqlFile);
        
        // Remove USE DATABASE statements (we already selected it)
        $sql = preg_replace('/USE\s+`?' . $dbname . '`?\s*;/i', '', $sql);
        
        // Remove comments and empty lines
        $sql = preg_replace('/--.*$/m', '', $sql); // Remove single line comments
        $sql = preg_replace('/\/\*.*?\*\//s', '', $sql); // Remove multi-line comments
        $sql = preg_replace('/^\s*[\r\n]/m', '', $sql); // Remove empty lines
        
        // Split by semicolon
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        
        foreach ($statements as $statement) {
            if (!empty($statement)) {
                if (!$conn->query($statement)) {
                    throw new Exception("Error executing statement: " . $conn->error . "\nStatement: " . substr($statement, 0, 100));
                }
            }
        }
        
        // Read and execute seed_data.sql
        $seedFile = __DIR__ . '/../database/seed_data.sql';
        if (file_exists($seedFile)) {
            $seedSql = file_get_contents($seedFile);
            
            // Remove USE DATABASE statements
            $seedSql = preg_replace('/USE\s+`?' . $dbname . '`?\s*;/i', '', $seedSql);
            
            // Remove comments and empty lines
            $seedSql = preg_replace('/--.*$/m', '', $seedSql);
            $seedSql = preg_replace('/\/\*.*?\*\//s', '', $seedSql);
            $seedSql = preg_replace('/^\s*[\r\n]/m', '', $seedSql);
            
            // Split by semicolon
            $seedStatements = array_filter(array_map('trim', explode(';', $seedSql)));
            
            foreach ($seedStatements as $statement) {
                if (!empty($statement)) {
                    if (!$conn->query($statement)) {
                        // Log error but continue (seed data is optional)
                        error_log("Seed data warning: " . $conn->error);
                    }
                }
            }
        }
        
        $conn->close();
        
        return [
            'status' => 'created',
            'message' => 'Database created and seeded successfully'
        ];
        
    } catch (Exception $e) {
        // Close connection if exists
        if (isset($conn) && $conn instanceof mysqli) {
            @$conn->close();
        }
        
        return [
            'status' => 'error',
            'message' => $e->getMessage()
        ];
    } catch (mysqli_sql_exception $e) {
        // Handle MySQL specific errors
        if (isset($conn) && $conn instanceof mysqli) {
            @$conn->close();
        }
        
        return [
            'status' => 'error',
            'message' => 'MySQL Error: ' . $e->getMessage()
        ];
    }
}

// Auto-initialize on first include
$initResult = initializeDatabase();

// Store result in session for toast notification (only if session not started)
if ($initResult['status'] === 'created') {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['db_init_success'] = true;
    $_SESSION['db_init_message'] = 'Database berhasil dibuat dan diisi dengan data sample!';
    error_log('[Hospital System] ' . $initResult['message']);
} elseif ($initResult['status'] === 'error') {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['db_init_error'] = true;
    $_SESSION['db_init_message'] = 'Gagal membuat database: ' . $initResult['message'];
    error_log('[Hospital System] Database initialization failed: ' . $initResult['message']);
}
