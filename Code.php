<!-- Vulnerable PHP Code: database_search.php -->
<?php
// WARNING: Intentionally vulnerable code for demonstration purposes.

// 1. SQL Injection Vulnerability: User input directly in the query
$user_id = $_GET['id'];
$conn = new mysqli('localhost', 'db_user', 'db_password', 'test_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Vulnerable Query: $user_id is not sanitized or parameterized
$sql = "SELECT username, email FROM users WHERE id = '$user_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // 2. Cross-Site Scripting (XSS) Vulnerability: Direct output of unsanitized data
        echo "<h1>User Profile for: " . $row['username'] . "</h1>"; 
        echo "<p>Email: " . $row['email'] . "</p>";
    }
} else {
    echo "No user found with ID: " . $user_id;
}
$conn->close();
?>
