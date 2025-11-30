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
$sql = "DELETE FROM eDoc Where id=""";

if($conn->query($sql)===TRUE)
{
    echo"Record deleted successfully";
}
else{
    "error deleting the record: ".$conn->error;
}


// Close the database connection
mysqli_close($conn);
?>