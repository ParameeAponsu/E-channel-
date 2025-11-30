<?php
/* IT22118936 K.A.E.H.N. Samarasinghe */
include 'paymentconfig.php';

$Uname=$_POST["fname"];
$Uemail=$_POST["femail"];
$Uaddress=$_POST["faddress"];
$Ucity=$_POST["fcity"];
$Unumber=$_POST["fnumber"];
$Uzip=$_POST["fzip"];
$Ucardnum=$_POST["fcnum"];

echo "* <br>";

$sql = "INSERT INTO payment (Card_Holder,email,phone_number,Address,Country,Zip_Code,Card_Number)
VALUES ('$Uname','$Uemail', '$Unumber','$Uaddress','$Ucity','$Uzip','$Ucardnum')";

echo "** <br>";


if ($conn->query($sql) === TRUE) {
  echo "Payment created successfully.";
  header("Location: PHP/paymentbill.php");
  exit;
} 
else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

echo "*** <br>";

$conn->close();
?>