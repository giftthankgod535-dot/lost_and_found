<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_id = $_POST['item-id'];
    $name = $_POST['your-name'];
    $contact = $_POST['contact-info'];

    // Mark the item as recovered
    $sql = "UPDATE lost_items SET recovered = 1 WHERE id = '$item_id'";

    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green; text-align:center;'>✅ Thank you, $name! The item (ID: $item_id) has been marked as recovered. We’ll contact you via $contact.</p>";
    } else {
        echo "<p style='color:red; text-align:center;'>❌ Error: " . mysqli_error($conn) . "</p>";
    }
}
?>
<a href='index.php'>← Go Back</a>