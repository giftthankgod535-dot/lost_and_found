<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost and Found Portal</title>

    <link rel="stylesheet" href="Styles.css">
</head>

<body>

    <div id="topbar">
        <header>
            <h1>University Lost & Found Portal</h1>
            <p>Report, Search, and Recover Lost Items</p>
        </header>
    </div>

    <nav>
        <a href="#report-lost-item">Report Lost Item</a> |
        <a href="#search-lost-items">Search Lost Items</a> |
        <a href="#recover-item">Recover Item</a>
    </nav>

    <div class="container" id="report-lost-item">
        <h2>Report a Lost Item</h2>
        <form action="/submit-lost-item.php" method="post">
            <label for="item-name">Item Name:</label><br>
            <input type="text" id="item-name" name="item-name" required><br><br>

            <label for="description">Description:</label><br>
            <textarea id="description" name="description" rows="4" cols="50" required></textarea><br><br>

            <label for="date-lost">Date Lost:</label><br>
            <input type="date" id="date-lost" name="date-lost" required><br><br>

            <label for="location-lost">Location Lost:</label><br>
            <input type="text" id="location-lost" name="location-lost" required><br><br>

            <input type="submit" value="Submit">
        </form>
    </div>

    <div class="container" id="search-lost-items">
        <h2>Search Lost Items</h2>
        <form action="/search-lost-items.php" method="get">
            <label for="search-query">Search by Item Name or Description:</label><br>
            <input type="text" id="search-query" name="search-query" required><br><br>

            <input type="submit" value="Search">
        </form>
    </div>

    <div class="container" id="recover-item">
        <h2>Recover an Item</h2>
        <form action="/recover-item.php" method="post">
            <label for="item-id">Item ID:</label><br>
            <input type="text" id="item-id" name="item-id" required><br><br>

            <label for="your-name">Your Name:</label><br>
            <input type="text" id="your-name" name="your-name" required><br><br>

            <label for="contact-info">Contact Information:</label><br>
            <input type="text" id="contact-info" name="contact-info" required><br><br>

            <input type="submit" value="Recover Item">
        </form>
    </div>

    <?php
include 'db.php';
$result = mysqli_query($conn, "SELECT * FROM lost_items WHERE recovered = 0 ORDER BY date_lost DESC");
?>

<div class="container">
  <h2>Currently Unrecovered Items</h2>
  <?php if (mysqli_num_rows($result) > 0): ?>
  <table border="1" width="100%" cellspacing="0" cellpadding="8">
    <tr style="background:#2A33AA;color:white;">
      <th>ID</th><th>Item Name</th><th>Description</th><th>Date Lost</th><th>Location</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['item_name'] ?></td>
      <td><?= $row['description'] ?></td>
      <td><?= $row['date_lost'] ?></td>
      <td><?= $row['location_lost'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
  <?php else: ?>
  <p>No unrecovered items yet 🎉</p>
  <?php endif; ?>
</div>

</body>
</html>