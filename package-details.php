
    





<?php

$package = isset($_GET['package']) ? $_GET['package'] : 'dubai';

$packages = [

"dubai" => [
"name" => "Dubai Adventure",
"location" => "Dubai, UAE",
"image" => "https://images.unsplash.com/photo-1512453979798-5ea266f8880c",
"duration" => "5 Days / 4 Nights",
"price" => "₹35,000",
"description" => "Luxury shopping, Burj Khalifa, desert safari and modern attractions."
],

"maldives" => [
"name" => "Maldives Escape",
"location" => "Maldives",
"image" => "https://images.unsplash.com/photo-1573843981267-be1999ff37cd",
"duration" => "4 Days / 3 Nights",
"price" => "₹50,000",
"description" => "Crystal-clear waters, luxury resorts and island adventures."
],

"paris" => [
"name" => "Paris Vacation",
"location" => "Paris, France",
"image" => "https://images.unsplash.com/photo-1431274172761-fca41d930114",
"duration" => "6 Days / 5 Nights",
"price" => "₹70,000",
"description" => "Eiffel Tower, Louvre Museum and romantic city experiences."
],

"switzerland" => [
"name" => "Swiss Alps Tour",
"location" => "Switzerland",
"image" => "https://images.unsplash.com/photo-1506744038136-46273834b3fb",
"duration" => "7 Days / 6 Nights",
"price" => "₹85,000",
"description" => "Snow-covered mountains, lakes and scenic train journeys."
],

"singapore" => [
"name" => "Singapore Delight",
"location" => "Singapore",
"image" => "https://images.unsplash.com/photo-1525625293386-3f8f99389edd",
"duration" => "5 Days / 4 Nights",
"price" => "₹42,000",
"description" => "Marina Bay Sands, Sentosa Island and world-class entertainment."
],

"bali" => [
"name" => "Bali Holiday",
"location" => "Bali, Indonesia",
"image" => "https://images.unsplash.com/photo-1537996194471-e657df975ab4",
"duration" => "5 Days / 4 Nights",
"price" => "₹45,000",
"description" => "Beautiful beaches, temples and tropical landscapes."
]

];

if (!isset($packages[$package])) {
    $package = "dubai";
}

$data = $packages[$package];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['name']; ?></title>
</head>
<body>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
font-family:Arial,sans-serif;
background:#f8f9fa;
}

.hero{
height:450px;
background:url('<?php echo $data['image']; ?>');
background-size:cover;
background-position:center;
position:relative;
}

.overlay{
position:absolute;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.5);
display:flex;
justify-content:center;
align-items:center;
color:white;
text-align:center;
}

.price{
font-size:32px;
font-weight:bold;
color:#0d6efd;
}

.card{
border:none;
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

<div class="hero">

<div class="overlay">

<div>
<h1><?php echo $data['name']; ?></h1>
<p><?php echo $data['location']; ?></p>
</div>

</div>

</div>

<div class="container py-5">

<div class="row">

<div class="col-md-8">

<h2>Package Overview</h2>

<p>
<?php echo $data['description']; ?>
</p>

<hr>

<h3>Package Includes</h3>

<ul>
<li>Hotel Accommodation</li>
<li>Airport Pickup & Drop</li>
<li>Breakfast & Dinner</li>
<li>Local Sightseeing</li>
<li>Professional Tour Guide</li>
</ul>

<hr>

<h3>Tour Itinerary</h3>

<p><strong>Day 1:</strong> Arrival and Hotel Check-in</p>
<p><strong>Day 2:</strong> City Tour</p>
<p><strong>Day 3:</strong> Adventure Activities</p>
<p><strong>Day 4:</strong> Shopping & Local Exploration</p>
<p><strong>Day 5:</strong> Departure</p>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h3><?php echo $data['name']; ?></h3>

<p>
<strong>Location:</strong><br>
<?php echo $data['location']; ?>
</p>

<p>
<strong>Duration:</strong><br>
<?php echo $data['duration']; ?>
</p>

<p class="price">
<?php echo $data['price']; ?>
</p>

<a href="contact.php" class="btn btn-success w-100">
Book Now
</a>

<a href="packages.php" class="btn btn-primary w-100 mt-2">
Back To Packages
</a>

</div>

</div>

</div>

</div>

</div>

<footer>
<p>© 2026 Travel Agency Management System</p>
</footer>

</body>
</html>
</body>
</html>