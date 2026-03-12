<?php
// Include the logger
require_once __DIR__ . '/includes/Logger.php';

echo "Testing logger...<br>";

// Test 1: Simple error
Logger::error("This is a test error");
echo "✓ Test 1: Simple error logged<br>";

// Test 2: Error with context
Logger::error("Database error occurred", [
    'query' => 'INSERT INTO table VALUES (...)',
    'user_id' => 123
]);
echo "✓ Test 2: Error with context logged<br>";

// Test 3: Log an exception
try {
    throw new Exception("Test exception for logging");
} catch (Exception $e) {
    Logger::exception($e, ['test' => 'true']);
    echo "✓ Test 3: Exception logged<br>";
}

// Test 4: Using helper functions
log_error("Using helper function");
echo "✓ Test 4: Helper function worked<br>";

echo "<br>Done! Check logs/app.log for results.";