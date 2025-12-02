<?php
// PostgreSQL connection parameters
$host = "localhost";
$port = "5432";
$dbname = "car_dealership";
$user = "postgreSQL";
$password = "Donclergy5680@";

// Build connection string
$connString = "host=$host port=$port dbname=$dbname user=$user password=$password";

// Attempt connection
$conn = pg_connect($connString);

if (!$conn) {
    echo "<h3 style='color:red;'>❌ Connection Failed</h3>";
    echo pg_last_error();
} else {
    echo "<h3 style='color:green;'>✅ Connected Successfully to PostgreSQL!</h3>";

    // Test query
    $result = pg_query($conn, "SELECT version();");
    if ($result) {
        $row = pg_fetch_row($result);
        echo "<p><strong>PostgreSQL Version:</strong> $row[0]</p>";
    }

    pg_close($conn);
}
?>