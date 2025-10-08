<?php
include("connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';

    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        $sql = "INSERT INTO contacts (name, email, subject, message)
                VALUES ('$name', '$email', '$subject', '$message')";
        
        if ($conn->query($sql) === TRUE) {
            echo "<h2 style='color:green;'>✅ Thank you, $name! Your message has been saved successfully.</h2>";
            echo "<a href='index.html'>Go back</a>";
        } else {
            echo "<p style='color:red;'>❌ Error: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color:red;'>⚠️ Please fill all fields before submitting.</p>";
    }

    $conn->close();
} else {
    echo "<p style='color:red;'>⚠️ Invalid form submission.</p>";
}
?>

