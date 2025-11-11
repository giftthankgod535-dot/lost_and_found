<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_name = $_POST['item-name'];
    $description = $_POST['description'];
    $date_lost = $_POST['date-lost'];
    $location_lost = $_POST['location-lost'];

    $sql = "INSERT INTO lost_items (item_name, description, date_lost, location_lost)
            VALUES ('$item_name', '$description', '$date_lost', '$location_lost')";

    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green; text-align:center;'>✅ Lost item reported successfully!</p>";
    } else {
        echo "<p style='color:red; text-align:center;'>❌ Error: " . mysqli_error($conn) . "</p>";
    }
}
?>
<a href='index.php'>← Go Back</a>

