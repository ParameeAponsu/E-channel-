<?php
 /* IT22050212 L.M. Karunaweera */
// Database connection details
$host = "localhost";
$username = "root";
$password = "";
$database = "eDoc";

// Create a connection to the database
$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$sql= "UPDATE eDoc SET id=";

if(mysqli_query($conn,$sql))
{
    echo"Recor update successfully";
}
else{
    echo"Error updating record: ".mysqli_error($conn);
}


// Close the database connection
mysqli_close($conn);
?>