
<?php
/* IT22129376 W A C S WIJESINGHE */
session_start(); // Start a PHP session

// Database connection details
$host = "localhost";
$username = "root";
$password = "";
$database = "eDoc";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get form data
$firstname = $_POST['FirstName'];
$lastname = $_POST['LastName'];
$username = $_POST['username'];
$birthday = $_POST['birthday'];
$gender = $_POST['Gender'];
$email = $_POST['email'];
$telnum = $_POST['telnum'];
$password1 = $_POST['password1'];

$submit=$_POST['submit'];
$result="SELECT email FROM registration WHERE email='$email'||username='$username'"; //Check if the username or email is taken already

if($result=$conn->query($result)){
	
	if($result->num_rows>0){
		echo "<script>alert('Username or email already exists...')</script>";
        echo "<script>setTimeout(\"location.href='../register.html';\",800);</script>";
	}
	else
	{
		
		$sql = "INSERT INTO registration(firstname, lastname, username, birthday, gender, email, telnum, password) 
        VALUES ('$firstname', '$lastname', '$username', '$birthday', '$gender', '$email', '$telnum', '$password1')";//Insert data into the database

		if ($conn->query($sql) === TRUE) 
		{
		    // Store the username in a session variable
            $_SESSION['username'] = $username;
            header("Location: welcome.php"); // Redirect to a welcome page
            exit;
		}
		else
		{
		    echo "Error: " . $sql . "<br>" . $conn->error;
		}
		
		
	}
	
}
mysqli_close($conn);
?>


