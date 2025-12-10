   <?php
include 'config.php';

$nameErr = $emailErr = $messageErr = "";
$name = $email = $message = "";
$successMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $valid = true;

    
    if (empty($_POST["name"])) {
        $nameErr = "This field is mandatory";
        $valid = false;
    } else {
        $name = $_POST["name"];
    }


    if (empty($_POST["email"])) {
        $emailErr = "This field is mandatory";
        $valid = false;
    } else {
        $email = $_POST["email"];
    }

    
    if (empty($_POST["message"])) {
        $messageErr = "This field is mandatory";
        $valid = false;
    } else {
        $message = $_POST["message"];
    }

    
    if ($valid) {
        $query = "INSERT INTO contacts (name,email,message) VALUES ('$name','$email','$message')";
        $run = mysqli_query($conn, $query);

        if ($run) {
            $successMsg = "Message sent successfully!";
            
            $name = $email = $message = "";
        } else {
            $successMsg = "Database error!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Contact - Fashion & Trends</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .error { color: red; font-size: 14px; }
    .success { color: green; font-size: 16px; margin-bottom: 10px; }
    input, textarea { width: 300px; padding: 5px; margin-bottom: 5px; }
  </style>
</head>
<body>

<header>
  <h1>Contact Us</h1>
  <nav>
    <a href="index.html">Home</a>
    <a href="2_trends.html">Trends</a>
    <a href="3_about.html">About</a>
    <a href="contact.php">Contact</a>
  </nav>
</header>

<main>
  <h2>Send us your Feedback</h2>

  <?php
  if (!empty($successMsg)) {
      echo "<p class='success'>$successMsg</p>";
      // Popup alert
      echo "<script>alert('$successMsg');</script>";
  }
  ?>

  <form method="POST">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo $name; ?>"><br>
    <span class="error"><?php echo $nameErr; ?></span><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo $email; ?>"><br>
    <span class="error"><?php echo $emailErr; ?></span><br>

    <label>Message:</label><br>
    <textarea name="message" rows="5"><?php echo $message; ?></textarea><br>
    <span class="error"><?php echo $messageErr; ?></span><br><br>

    <button type="submit" name="submit">Submit</button>
  </form>
</main>

<footer>
  <p>© 2025 Fashion & Trends</p>
</footer>
</body>
</html>