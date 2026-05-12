<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Input Example</title>
</head>
<body>

<h2>Enter Your Details</h2>

<!-- Leave action empty to process on the same page -->
<form method="POST" action="">
    RollNo: <input type="number" name="rollNo" required><br><br>
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    <input type="submit" name="submit" value="Submit data">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Fixed the $_POST syntax
    // 2. Added basic validation to ensure keys exist
    $rollNo = $_POST['rollNo'] ?? 'N/A';
    $name   = $_POST['name'] ?? 'N/A';
    $email  = $_POST['email'] ?? 'N/A';

    echo "<h2>Form Data Received:</h2>";
    // 3. Fixed semicolons and concatenation
    echo "RollNo: " . htmlspecialchars($rollNo) . "<br>";
    echo "Name: " . htmlspecialchars($name) . "<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
}
?>

</body>
</html>