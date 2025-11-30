<?php
/* IT22266682 P.S. Aponsu */
$conn = mysqli_connect("localhost", "root", "", "eDoc");

if (!$conn){
    die("Connection Failed!" . mysqli_connect_error());
}

?>