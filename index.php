<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

.navbar{
background:#0d6efd;
}

.navbar-brand,
.nav-link{
color:white !important;
font-weight:500;
}

.hero{
height:90vh;
background:url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');
background-size:cover;
background-position:center;
display:flex;
align-items:center;
justify-content:center;
text-align:center;
color:white;
}

.hero-content{
background:rgba(0,0,0,0.5);
padding:40px;
border-radius:15px;
}

.section-title{
text-align:center;
margin-bottom:40px;
font-weight:bold;
}

.destination-card img{
height:250px;
object-fit:cover;
}

footer{
background:#212529;
color:white;
padding:20px;
text-align:center;
margin-top:50px;
}

</style>

</head>
<body>

<!-- Navbar -->

<nav class="navbar navbar-expand-lg">
<div class="container">

<a class="navbar-brand" href="#">
Travel Agency
</a>

<button class="navbar-toggler bg-white"
data-bs-toggle="collapse"
data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse"
id="menu">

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
<a class="nav-link" href="contact.php">Contact</a>
</li>

</ul>

</div>
</div>
</nav>

<!-- Hero Section -->

<section class="hero">

<div class="hero-content">

<h1 class="display-3">
Explore The World
</h1>

<p class="lead">
Discover Amazing Destinations and Tour Packages
</p>

<a href="packages.php"
class="btn btn-warning btn-lg">
Book Now
</a>

</div>

</section>

<!-- Popular Destinations -->

<section class="container my-5">

<h2 class="section-title">
Popular Destinations
</h2>

<div class="row g-4">

<div class="col-md-4">

<div class="card destination-card">

<img src="https://images.unsplash.com/photo-1521295121783-8a321d551ad2"
class="card-img-top">

<div class="card-body">

<h5>Paris</h5>

<p>
Experience the city of love and culture.
</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card destination-card">

<img src="https://images.unsplash.com/photo-1548013146-72479768bada"
class="card-img-top">

<div class="card-body">

<h5>Dubai</h5>

<p>
Luxury shopping and modern attractions.
</p>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card destination-card">

<img src="https://images.unsplash.com/photo-1505761671935-60b3a7427bad"
class="card-img-top">

<div class="card-body">

<h5>Maldives</h5>

<p>
Relax on beautiful tropical islands.
</p>

</div>

</div>

</div>

</div>

</section>

<!-- Packages -->

<section class="container my-5">

<h2 class="section-title">
Popular Packages
</h2>

<div class="row g-4">

<div class="col-md-4">

<div class="card">

<div class="card-body">

<h4>Dubai Tour</h4>

<p>5 Days / 4 Nights</p>

<h5>₹35,000</h5>

<a href="package-details.php"
class="btn btn-primary">
View Details
</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card">

<div class="card-body">

<h4>Maldives Holiday</h4>

<p>4 Days / 3 Nights</p>

<h5>₹50,000</h5>

<a href="package-details.php"
class="btn btn-primary">
View Details
</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card">

<div class="card-body">

<h4>Paris Vacation</h4>

<p>6 Days / 5 Nights</p>

<h5>₹70,000</h5>

<a href="package-details.php"
class="btn btn-primary">
View Details
</a>

</div>

</div>

</div>

</div>

</section>

<!-- Why Choose Us -->

<section class="container my-5">

<h2 class="section-title">
Why Choose Us
</h2>

<div class="row text-center">

<div class="col-md-4">
<h4>Best Prices</h4>
<p>Affordable travel packages.</p>
</div>

<div class="col-md-4">
<h4>24/7 Support</h4>
<p>Always available for assistance.</p>
</div>

<div class="col-md-4">
<h4>Trusted Agency</h4>
<p>Thousands of happy travelers.</p>
</div>

</div>

</section>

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