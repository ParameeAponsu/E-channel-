<?php
/* IT22118936 K.A.E.H.N. Samarasinghe */
$servername = "localhost";
$username = "payroot";
$password = "5326psvm";
$dbname = "eDoc";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
else {
  echo '<h6>Its working!!<br></h6>';
}

?>