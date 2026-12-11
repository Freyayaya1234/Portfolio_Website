<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Contact Me Here</title>
<link rel="stylesheet" href="style.css" />
<link rel="stylesheet" href="general.css" />
</head>
<body>
<?php
// If form submitted, insert values into the database. Placeholder!!!!
if (isset($_POST['email'])){
    $email = filter_var($_POST['email'],  FILTER_SANITIZE_EMAIL);
    $message = $_POST['message'];
    $to = "horlefreya@gmail.com";
    $headers = "From: " . $email . "\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    mail($to, "Portfolio Website Contact Form" , $message, $headers);
	
    // Remove all illegal characters from email
    //$email = filter_var($email, FILTER_SANITIZE_EMAIL);

    // Validate e-mail
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo("$email is a valid email address");
        // Redirect user to confirm.html
	    header("Location: confirm.html");
    } else {
       echo "<div class='form'>
<h3>Email is invalid.</h3>
<br/>Click here to <a style='color: #fff' href='contactme.php'>Try again</a></div>";
	}
    }else{
?>
  
  <div id="mySidenav" class="sidenav">
    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
    <a href="home.html">Home</a>
    <a href="aboutme.html">About Me</a>
    <a href="portfolio.html">Portfolio</a>
    <a class="active" href="contactme.php">Contact Me</a>
  </div>

  <span style="color:white;font-size:40px;cursor:pointer" onclick="openNav()">&#9776;Menu</span>
 
<script src="sideNav.js"></script>

<div class="form">
<h1>Use this form to contact me via email:</h1>
<form action="" method="post" name="contact">
<input type="text" name="email" placeholder="Email" required />
<input type="text" name="message" placeholder="Write message here..." required />
<br><input name="submit" type="submit" value="Submit" /> <!--check if this works later!-->
</form>
</div>
<?php } ?>
</body>
</html>