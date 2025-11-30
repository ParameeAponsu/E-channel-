<?php
/* IT22118936 K.A.E.H.N. Samarasinghe */


echo '<h2>Update Payment</h2>
    <form action="paymentbillupdate.php" method="post">
        paymentID: <input type="text" name="id"><br><br>
        Email: <input type="text" name="amount"><br><br>
        Mob.No: <input type="text" name="description"><br><br>
        <input type="submit" value="Update Payment details">
    </form>';
?>

<?php
include 'paymentconfig.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST['paymentID'];
        $email = $_POST['email'];
        $number = $_POST['phone_number'];
    
        $sql = "UPDATE payment SET email='$email', phone_number='$number' WHERE paymentID=$id";
        
        if ($conn->query($sql) === TRUE) {
            echo "Payment updated successfully.";

        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
    echo "*** <br>";
    
    $conn->close();
    
?>