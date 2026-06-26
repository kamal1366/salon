<?php






$conn = new mysqli("localhost", "root", "", "js_first");

if ($conn->connect_error) {
  die("Connection failed");
}


$first = $_POST['first_name'];
$last = $_POST['last_name'];
$call = $_POST['call'];
$message = $_POST['message'];

$sql = "INSERT INTO reserv (first_name, last_name, mobile, extra_text)
VALUES ('$first', '$last', '$call', '$message')";

if ($conn->query($sql)) {
  echo "OK";
} else {
  echo "ERROR";
}

$conn->close();
?>



