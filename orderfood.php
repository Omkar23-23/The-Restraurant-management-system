<?php
// Get form input values
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$food = $_POST['food'];
$quantity = $_POST['quantity'];
$notes = $_POST['notes'];

// Validate form input
if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($food) || empty($quantity)) {
  // Handle invalid input
  echo "Please fill all required fields";
  exit;
}

// Connect to database
$servername = "localhost";
$username = "root";
$password = "";
$db = "loginsystem";

$conn = mysqli_connect($servername, $username, $password, $db);
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

// Insert order into database
$sql = "INSERT INTO `order_food`(`name`, `email`, `phone`, `address`, `food`, `quantity`, `notes`) 
VALUES ('$name','$email','$phone','$address','$food','$quantity','$notes')";

if (mysqli_query($conn, $sql)) {
  // Handle successful order
   echo '<script>alert("Order placed successfully")</script>';
} else {
  // Handle failed order
  echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

mysqli_close($conn);
?>
