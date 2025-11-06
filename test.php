<?php
require 'db.php'; // connect to database

$sql = "SELECT * FROM registrations"; // fetch all records
$result = $conn->query($sql);

if (!$result) {
    die("Error: " . $conn->error);
}

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "Name: " . $row['first_name'] . " " . $row['last_name'] . "<br>";
    }
} else {
    echo "No records found";
}

$conn->close();
?>
