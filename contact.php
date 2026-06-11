<?php
$conn = mysqli_connect("localhost","root","","Travelagency");

if(isset($_POST['send']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contact(name,email,subject,message)
            VALUES('$name','$email','$subject','$message')";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>alert('Message Sent Successfully');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
body{font-family:Arial,sans-serif;}
.navbar{background:#0d6efd;}
.navbar-brand,.nav-link{color:white!important;}
.banner{
height:350px;
background:linear-gradient(rgba(0,0,0,.5),rgba(0,0,0,.5)),
url('https://images.unsplash.com/photo-1516321318423-f06f85e504b3');
background-size:cover;
background-position:center;
display:flex;
justify-content:center;
align-items:center;
color:white;
text-align:center;
}
.contact-card{border:none;border-radius:15px;}
.info-box{
background:#0d6efd;
color:white;
padding:25px;
border-radius:10px;
margin-bottom:15px;
}
footer{
background:#212529;
color:white;
text-align:center;
padding:20px;
margin-top:50px;
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
<div class="container">
<a class="navbar-brand" href="index.php">Travel Agency</a>
</div>
</nav>

<section class="banner">
<div>
<h1 class="display-4">Contact Us</h1>
<p>We're Here To Help You Plan Your Next Journey</p>
</div>
</section>

<section class="container py-5">
<div class="row">

<div class="col-md-5">
<h2 class="mb-4">Get In Touch</h2>

<div class="info-box">
<h5><i class="fa-solid fa-user"></i> Name</h5>
<p>Pragathesh</p>
</div>

<div class="info-box">
<h5><i class="fa-solid fa-phone"></i> Contact Number</h5>
<p>+91 9159316999</p>
</div>

<div class="info-box">
<h5><i class="fa-solid fa-envelope"></i> Email Address</h5>
<p>pragabalasubramanian@gmail.com</p>
</div>
</div>

<div class="col-md-7">
<div class="card contact-card shadow">
<div class="card-body p-4">

<h3 class="mb-4">Send Message</h3>

<form method="POST">

<div class="mb-3">
<label>Your Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label>Email Address</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Subject</label>
<input type="text" name="subject" class="form-control" required>
</div>

<div class="mb-3">
<label>Message</label>
<textarea name="message" class="form-control" rows="5" required></textarea>
</div>

<button type="submit" name="send" class="btn btn-primary">
Send Message
</button>

</form>

</div>
</div>
</div>

</div>
</section>

<footer>
<p>© 2026 Travel Agency Management System. All Rights Reserved.</p>
</footer>

</body>
</html>
