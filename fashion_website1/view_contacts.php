 <?php
include 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Contacts - Fashion & Trends</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        h1 {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<header>
  <h1>Contact Messages</h1>
  <nav style="text-align:center;">
    <a href="index.html">Home</a> |
    <a href="contact.php">Contact</a>
  </nav>
</header>

<main>
<?php
$query = "SELECT * FROM contacts ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0) {
    echo "<table>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Message</th></tr>";
    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>". $row['id'] ."</td>";
        echo "<td>". $row['name'] ."</td>";
        echo "<td>". $row['email'] ."</td>";
        echo "<td>". $row['message'] ."</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='text-align:center; color:red;'>No messages found!</p>";
}
?>
</main>

<footer>
  <p style="text-align:center;">© 2025 Fashion & Trends</p>
</footer>

</body>
</html>
