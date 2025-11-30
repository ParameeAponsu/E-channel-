<!-- IT22129376 W A C S WIJESINGHE-->
<!DOCTYPE html>
<html>

<head>
    <title>Welcome</title>
    <link rel="stylesheet" href="css/homeDesigns.css">
    <link rel="stylesheet" href="css/register.css">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-image: url("../images/bgpic.jpg");
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
            font-family: Arial, Helvetica, sans-serif;
        }

        .welcome-container {
            margin: auto;
            padding: 20px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
            width: fit-content;
            text-align: center;
            margin-top: 100px;
        }

        .welcome-message {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .welcome-username {
            font-size: 30px;
            color: blue; 
        }

        .back-to-home {
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="welcome-container">
        <div class="welcome-message">
            Welcome to eDoc!
        </div>
        <?php
        session_start(); // Start a PHP session
        if (isset($_SESSION['username'])) {
            $username = $_SESSION['username'];
            echo "<div class='welcome-username'>Hello $username!</div>";
        } else {
            echo "<div class='welcome-username'>Hello!</div>";
        }
        ?>
        <div class="back-to-home">
            <a href="../home.html">Back to Home</a>
        </div>
    </div>
</body>

</html>
