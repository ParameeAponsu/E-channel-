<?php
/* IT22266682 P.S. Aponsu */
$conn = mysqli_connect("localhost", "root", "", "eDoc");

if (!$conn){
    die("Connection Failed!" . mysqli_connect_error());
}

?>

<?php

if (isset($_GET["id"]))
{
    $id = $_GET["id"];

    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "eDoc";
    
    $connection = new mysqli($servername, $username, $password, $database);

    $sql = "DELETE FROM reservation WHERE id = $id";
    $connection->query($sql);
}

header("location:../php/reservation_read.php");
exit;
?>