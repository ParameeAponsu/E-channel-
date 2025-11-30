<?php
/* IT22063014 N.M. Aqeel */
$conn = mysqli_connect("localhost", "root", "", "user_login");

if (!$conn){
    die("Connection Failed!" . mysqli_connect_error());
}

if (isset($_POST['submit']))
{   
    
    $Email = $_POST['Email'];
	$password = $_POST['password'];

    
    $sql = "INSERT INTO users (usersEmail, usersPwd) VALUES ('$Email', '$password')";

    $result = mysqli_query($conn, $sql);
        
    if($result)
    {
        // echo "User successfully created";
        header('location:../php/Login.html');
    }
    else{
        die(mysqli_error($conn));
    }
}
    
mysqli_close($conn);

?>