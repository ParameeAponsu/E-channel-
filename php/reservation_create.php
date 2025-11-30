<?php
/* IT22266682 P.S. Aponsu */
$conn = mysqli_connect("localhost", "root", "", "eDoc");

if (!$conn){
    die("Connection Failed!" . mysqli_connect_error());
}

if (isset($_POST['submit']))
{   
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $doctorname = $_POST['doctorname'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    $sql = "INSERT INTO reservation(firstname, lastname, mobile, email, address, doctorname, date, time) 
    VALUES ('$firstname', '$lastname', '$mobile', '$email', '$address', '$doctorname', '$date', '$time')";

    $result = mysqli_query($conn, $sql);
        
    if($result)
    {
        // echo "Reservation Successfully Created";
        header('location:../php/reservation.html');
    }
    else{
        die(mysqli_error($conn));
    }
}
    
mysqli_close($conn);

?>