<?php
/* IT22063014 N.M. Aqeel */
$conn = mysqli_connect("localhost", "root", "", "user_login");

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
    $database = "user_login";
    
    $connection = new mysqli($servername, $username, $password, $database);

    $sql = "DELETE FROM users WHERE id = $id";
    $connection->query($sql);
}

header("location:../php/login_view.php");
exit;
?>