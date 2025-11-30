<?php
/* IT22063014 N.M. Aqeel */
    include "login_config.php";

    $sql = "SELECT *FROM users";

    $result = $conn->query($sql)

?>

<!DOCTYPE html>
<html>

    <head>
        <link rel="stylesheet" href="css/Login.css">
        <link rel="stylesheet" href="CSS/homeDesigns.css">
        <meta charset="utf-8">
        <title>Login Page</title>
    </head>

    <body>
        <!-- Header -->
        
    <div class="nav-bar">
        <ul>
         <li class=""><a href="#home"><img class="logo" src="images/logo.jpeg"></a></li>
         <li class="aling"><a href="#home">Services</a></li>
         <li class="aling"><a href="#news">Find Doctors</a></li>
         <li class="aling"><a href="#contact">Find Medicine</a></li>
         <li class="aling"><a href="#about">Help</a></li>
         
         <button id="login_btn">
            <a href="Login.html" >LOGIN</a>
         </button>
         </ul>

    </div>

    <div class="bg">
            <img style="width: 100%;" src="images/ff.jpg" alt="img">
            
        </div>


    <body>
    <div class="container">
    <table class="table" style="border:1px solid black;  border-collapse: collapse; margin:auto; BACKGROUND-COLOR: white;">
        <thead>
            <tr>
                <th style="border:1px solid black;  border-collapse: collapse; padding:10px;">ID</th>
                <th style="border:1px solid black;  border-collapse: collapse; padding:10px;">E-mail</th>
                <th style="border:1px solid black;  border-collapse: collapse; padding:10px;">Password</th>

                
            </tr>
        </thread>
    </tbody>
        <?php
            if($result->num_rows>0){
                while($row = $result->fetch_assoc()){

        ?>
                    <tr>
                    <td style="border:1px solid black;  border-collapse: collapse; padding:10px;"><?php echo $row['id']; ?> </td>
                    <td style="border:1px solid black;  border-collapse: collapse; padding:10px;"><?php echo $row['usersEmail']; ?> </td>
                    <td style="border:1px solid black;  border-collapse: collapse; padding:10px;"><?php echo $row['usersPwd']; ?> </td>
                    <td style="border:1px solid black;  border-collapse: collapse; padding:10px;">
                    <a class="update"  href="form.php?id=<?php echo $row['id']; ?>">
                        Edit
                    </a> &nbsp;
                    <a class="danger" href="login_delete.php?id=<?php echo $row['id']; ?>">
                    Delete</a></td>
                        </tr>

                    <?php
                }
            }
            ?>

            </tbody>
        </table>
        </div>
    </body>
    </html>
























        
 




















               <!--footer-->

               <footer>
            <hr class="f-hr">
            <br><br>
            <p class="footer">
            <div class="f-lists">
                <ul class="f-li1">
                <li><b>e Doc</b></li>
                <li><a href="#home">- About us</a></li>
                <li><a href="#home">- Services</a></li>
                <li><a href="#home">- Careers</a></li>
                <li><a href="#home">- Services</a></li>
                <li><a href="#home">- Contact Us</a></li>
                <p class="f-call">CALL NOW :<br>+94 111111111/<br>+94 11000000</p>
                </ul>
        
                <ul class="f-li2">
                <li><b>For patients</b></li>
                <li><a href="#home">Search for doctors</a></li>
                <li><a href="#home">Search for clinics</a></li>
                <li><a href="#home">Serch for hopitals</a></li>
                <li><a href="#home">Test reports</a></li>
                <li><a href="#home">Primium Packages</a></li>
                <li><a href="#home">Health issues</a></li>
                <li><a href="#home">Health app</a></li>
                </ul>
        
                <ul class="f-li3">
                <li><b>More</b></li>
                <li><a href="#home">- Help</a></li>
                <li><a href="#home">- Terms & conditions</a></li>
                <li><a href="#home">- Privacy policy</a></li>
                <li><a href="#home">- Developers</a></li>
                <li><a href="#home">- F&Q</a></li>
                </ul>
                
                <ul class="f-li4">
                <li><b>Social</b></li>
                <li><a href="#home">-- Facebook</a></li>
                <li><a href="#home">-- Instagram</a></li>
                <li><a href="#home">-- Twitter</a></li>
                <li><a href="#home">-- Linkdin</a></li>
                <li><a href="#home">-- Youtube</a></li>
                </ul>
            </div>
        
            <div class="f-logo">
            <img src="images/f-logo.jpeg" alt="e-doc" height="150px" width="250px">
            </div>
            </p>
        </footer>
        <script src="js/Login.js"></script>  
    </body>
</html>
























