<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
font-family:Arial, sans-serif;
}

.navbar{
background:#0d6efd;
}

.navbar-brand,
.nav-link{
color:white !important;
}

.banner{
height:350px;
background:linear-gradient(rgba(0,0,0,.5),rgba(0,0,0,.5)),
url('https://images.unsplash.com/photo-1469854523086-cc02fe5d8800');
background-size:cover;
background-position:center;
display:flex;
justify-content:center;
align-items:center;
color:white;
text-align:center;
}

.package-card{
transition:0.3s;
border:none;
}

.package-card:hover{
transform:translateY(-8px);
}

.package-card img{
height:250px;
object-fit:cover;
}

.price{
font-size:24px;
font-weight:bold;
color:#0d6efd;
}

.rating{
color:orange;
}

.section-title{
text-align:center;
font-weight:bold;
margin-bottom:40px;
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
<a class="nav-link" href="contact.php">Contact</a>
</li>

</ul>

</div>

</div>

</nav>

<!-- Banner -->

<section class="banner">

<div>

<h1 class="display-4">
Tour Packages
</h1>

<p>
Choose Your Perfect Holiday Package
</p>

</div>

</section>

<!-- Packages Section -->

<section class="container py-5">

<h2 class="section-title">
Popular Tour Packages
</h2>

<div class="row g-4">

<!-- Package 1 -->

<div class="col-md-4">

<div class="card package-card shadow">

<img src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c"
class="card-img-top">

<div class="card-body">

<h4>Dubai Adventure</h4>

<p>
<i class="fa-solid fa-location-dot"></i>
Dubai, UAE
</p>

<p>
<i class="fa-solid fa-clock"></i>
5 Days / 4 Nights
</p>

<div class="rating">
★★★★★
</div>

<h3 class="price">
₹35,000
</h3>

<a href="package-details.php?package=dubai"
class="btn btn-primary w-100">
View Details
</a>

</div>

</div>

</div>

<!-- Package 2 -->

<div class="col-md-4">

<div class="card package-card shadow">

<img src="https://images.unsplash.com/photo-1573843981267-be1999ff37cd"
class="card-img-top">

<div class="card-body">

<h4>Maldives Escape</h4>

<p>
<i class="fa-solid fa-location-dot"></i>
Maldives
</p>

<p>
<i class="fa-solid fa-clock"></i>
4 Days / 3 Nights
</p>

<div class="rating">
★★★★★
</div>

<h3 class="price">
₹50,000
</h3>

<a href="package-details.php?package=maldives"
class="btn btn-primary w-100">
View Details
</a>

</div>

</div>

</div>

<!-- Package 3 -->

<div class="col-md-4">

<div class="card package-card shadow">

<img src="https://images.unsplash.com/photo-1431274172761-fca41d930114"
class="card-img-top">

<div class="card-body">

<h4>Paris Vacation</h4>

<p>
<i class="fa-solid fa-location-dot"></i>
Paris, France
</p>

<p>
<i class="fa-solid fa-clock"></i>
6 Days / 5 Nights
</p>

<div class="rating">
★★★★★
</div>

<h3 class="price">
₹70,000
</h3>

<a href="package-details.php?package=paris"
class="btn btn-primary w-100">
View Details
</a>

</div>

</div>

</div>

<!-- Package 4 -->

<div class="col-md-4">

<div class="card package-card shadow">

<img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb"
class="card-img-top">

<div class="card-body">

<h4>Swiss Alps Tour</h4>

<p>
<i class="fa-solid fa-location-dot"></i>
Switzerland
</p>

<p>
<i class="fa-solid fa-clock"></i>
7 Days / 6 Nights
</p>

<div class="rating">
★★★★☆
</div>

<h3 class="price">
₹85,000
</h3>

<a href="package-details.php?package=switzerland"
class="btn btn-primary w-100">
View Details
</a>

</div>

</div>

</div>

<!-- Package 5 -->

<div class="col-md-4">

<div class="card package-card shadow">

<img src="https://images.unsplash.com/photo-1525625293386-3f8f99389edd"
class="card-img-top">

<div class="card-body">

<h4>Singapore Delight</h4>

<p>
<i class="fa-solid fa-location-dot"></i>
Singapore
</p>

<p>
<i class="fa-solid fa-clock"></i>
5 Days / 4 Nights
</p>

<div class="rating">
★★★★★
</div>

<h3 class="price">
₹42,000
</h3>

<a href="package-details.php?package=singapore"
class="btn btn-primary w-100">
View Details
</a>

</div>

</div>

</div>

<!-- Package 6 -->

<div class="col-md-4">

<div class="card package-card shadow">

<img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4"
class="card-img-top">

<div class="card-body">

<h4>Bali Holiday</h4>

<p>
<i class="fa-solid fa-location-dot"></i>
Bali, Indonesia
</p>

<p>
<i class="fa-solid fa-clock"></i>
5 Days / 4 Nights
</p>

<div class="rating">
★★★★★
</div>

<h3 class="price">
₹45,000
</h3>

<a href="package-details.php?package=bali"
class="btn btn-primary w-100">
View Details
</a>

</div>

</div>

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