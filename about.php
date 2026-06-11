<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    font-family: Arial, sans-serif;
}

.navbar{
    background:#0d6efd;
}

.navbar-brand,
.nav-link{
    color:white !important;
}

.page-banner{
    background:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),
    url('https://images.unsplash.com/photo-1488646953014-85cb44e25828');
    background-size:cover;
    background-position:center;
    height:350px;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
}

.section-title{
    text-align:center;
    margin-bottom:40px;
    font-weight:bold;
}

.team-card img{
    height:250px;
    object-fit:cover;
}

.counter-box{
    background:#0d6efd;
    color:white;
    padding:30px;
    border-radius:10px;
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

<!-- Navbar -->

<nav class="navbar navbar-expand-lg">
<div class="container">

<a class="navbar-brand" href="index.php">
Travel Agency
</a>

<button class="navbar-toggler bg-white"
data-bs-toggle="collapse"
data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="about.php">About Us</a>
</li>

<li class="nav-item">
<a class="nav-link" href="destinations.php">Destinations</a>
</li>

<li class="nav-item">
<a class="nav-link" href="packages.php">Tour Packages</a>
</li>

<li class="nav-item">
<a class="nav-link" href="gallery.php">Gallery</a>
</li>

<li class="nav-item">
<a class="nav-link" href="contact.php">Contact</a>
</li>

</ul>

</div>

</div>
</nav>

<!-- Banner -->

<section class="page-banner">

<div class="text-center">

<h1 class="display-4">About Us</h1>

<p>Know More About Our Travel Agency</p>

</div>

</section>

<!-- Company Intro -->

<section class="container py-5">

<div class="row align-items-center">

<div class="col-md-6">

<img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee"
class="img-fluid rounded">

</div>

<div class="col-md-6">

<h2>Who We Are</h2>

<p>
Travel Agency Management System is a leading travel company
dedicated to providing unforgettable travel experiences.
We help customers discover amazing destinations, book
affordable tour packages, and enjoy hassle-free vacations.
</p>

<p>
Our mission is to make travel accessible, enjoyable,
and memorable for everyone.
</p>

</div>

</div>

</section>

<!-- Mission & Vision -->

<section class="container py-5">

<div class="row">

<div class="col-md-6">

<div class="card shadow">

<div class="card-body">

<h3>Our Mission</h3>

<p>
To provide high-quality travel services and help people
explore the world through safe, affordable, and exciting journeys.
</p>

</div>

</div>

</div>

<div class="col-md-6">

<div class="card shadow">

<div class="card-body">

<h3>Our Vision</h3>

<p>
To become the most trusted travel agency by offering
exceptional customer service and innovative travel solutions.
</p>

</div>

</div>

</div>

</div>

</section>

<!-- Services -->

<section class="container py-5">

<h2 class="section-title">Our Services</h2>

<div class="row text-center">

<div class="col-md-3">
<h4>Tour Packages</h4>
<p>Domestic & International Tours</p>
</div>

<div class="col-md-3">
<h4>Hotel Booking</h4>
<p>Affordable Hotel Reservations</p>
</div>

<div class="col-md-3">
<h4>Flight Booking</h4>
<p>Best Flight Deals</p>
</div>

<div class="col-md-3">
<h4>Travel Support</h4>
<p>24/7 Customer Assistance</p>
</div>

</div>

</section>

<!-- Statistics -->

<section class="container py-5">

<h2 class="section-title">Our Achievements</h2>

<div class="row text-center">

<div class="col-md-3">
<div class="counter-box">
<h2>5000+</h2>
<p>Happy Customers</p>
</div>
</div>

<div class="col-md-3">
<div class="counter-box">
<h2>250+</h2>
<p>Tour Packages</p>
</div>
</div>

<div class="col-md-3">
<div class="counter-box">
<h2>100+</h2>
<p>Destinations</p>
</div>
</div>

<div class="col-md-3">
<div class="counter-box">
<h2>10+</h2>
<p>Years Experience</p>
</div>
</div>

</div>

</section>

<!-- Team -->

<section class="container py-5">



<!-- Footer -->

<footer>

<p>
© 2026 Travel Agency Management System.
All Rights Reserved.
</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>




</body>
</html>