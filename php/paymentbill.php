<?php
/* IT22118936 K.A.E.H.N. Samarasinghe */
include 'paymentconfig.php';

$sql = "SELECT * FROM payment";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo " PaymentID: " . $row['paymentID'] . " <br><br> Name: " . $row['Card_Holder'] . "<br><br> Email: " . $row['email'] . "<br><br> Mob.no: " . $row['phone_number'] .
         "<br><br> Address: " . $row['Address'] . "<br><br> Country: " . $row['Country'] . "<br><br> Zip: " . $row['Zip_Code'] . "<br><br> Card Number: " . $row['Card_Number'] . "<br>";
    }
} else {
    echo "No payments found.";
}

$conn->close();
?>

<?php
echo '<a class="viewbill" href="paymentbillupdate.php" style="color: black;">Update payment Details</a>';

?>
