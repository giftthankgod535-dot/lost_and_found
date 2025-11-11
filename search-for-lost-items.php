<?php
include 'db.php';

if (isset($_GET['search-query'])) {
    $query = $_GET['search-query'];
    $sql = "SELECT * FROM lost_items 
            WHERE item_name LIKE '%$query%' OR description LIKE '%$query%'";
    $result = mysqli_query($conn, $sql);

    echo "<h2 style='text-align:center;'>Search Results for '$query'</h2>";
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div style='border:1px solid #ccc; margin:10px; padding:10px;'>
                    <strong>ID:</strong> {$row['id']}<br>
                    <strong>Item:</strong> {$row['item_name']}<br>
                    <strong>Description:</strong> {$row['description']}<br>
                    <strong>Date Lost:</strong> {$row['date_lost']}<br>
                    <strong>Location:</strong> {$row['location_lost']}
                  </div>";
        }
    } else {
        echo "<p style='text-align:center;'>No items found.</p>";
    }
}
?>
<a href='index.php'>← Go Back</a>
