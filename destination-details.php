



<?php

$id = isset($_GET['id']) ? $_GET['id'] : 1;

$destinations = [

1 => [
"name" => "Paris",
"country" => "France",
"image" => "https://images.unsplash.com/photo-1431274172761-fca41d930114",
"description" => "Paris is known as the City of Love and is famous for the Eiffel Tower, Louvre Museum, and rich culture.",
"duration" => "5 Days / 4 Nights",
"price" => "₹70,000"
],

2 => [
"name" => "Dubai",
"country" => "UAE",
"image" => "https://images.unsplash.com/photo-1512453979798-5ea266f8880c",
"description" => "Dubai is famous for luxury shopping, modern architecture, and desert safari adventures.",
"duration" => "5 Days / 4 Nights",
"price" => "₹35,000"
],

3 => [
"name" => "Maldives",
"country" => "Maldives",
"image" => "https://images.unsplash.com/photo-1573843981267-be1999ff37cd",
"description" => "Maldives offers crystal-clear waters, luxury resorts, and beautiful beaches.",
"duration" => "4 Days / 3 Nights",
"price" => "₹50,000"
],

4 => [
"name" => "Switzerland",
"country" => "Switzerland",
"image" => "https://images.unsplash.com/photo-1506744038136-46273834b3fb",
"description" => "Switzerland is famous for snowy mountains, lakes, and breathtaking scenery.",
"duration" => "7 Days / 6 Nights",
"price" => "₹85,000"
],

5 => [
"name" => "Singapore",
"country" => "Singapore",
"image" => "https://images.unsplash.com/photo-1525625293386-3f8f99389edd",
"description" => "Singapore combines modern city attractions with world-class entertainment.",
"duration" => "5 Days / 4 Nights",
"price" => "₹42,000"
],

6 => [
"name" => "Bali",
"country" => "Indonesia",
"image" => "https://images.unsplash.com/photo-1537996194471-e657df975ab4",
"description" => "Bali is a tropical paradise known for beaches, temples, and natural beauty.",
"duration" => "5 Days / 4 Nights",
"price" => "₹45,000"
]

];

$data = $destinations[$id];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title><?php echo $data['name']; ?> Details</title>
</head>
<body>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
font-family:Arial,sans-serif;
}

.banner{
height:450px;
background:url('<?php echo $data['image']; ?>');
background-size:cover;
background-position:center;
}

.details{
padding:50px 0;
}

.price{
font-size:30px;
font-weight:bold;
color:#0d6efd;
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

<div class="banner"></div>

<div class="container details">

<h1><?php echo $data['name']; ?></h1>

<h4 class="text-primary">
Country: <?php echo $data['country']; ?>
</h4>

<hr>

<p>
<?php echo $data['description']; ?>
</p>

<div class="row mt-4">

<div class="col-md-6">

<h5>Tour Duration</h5>

<p>
<?php echo $data['duration']; ?>
</p>

</div>

<div class="col-md-6">

<h5>Package Price</h5>

<p class="price">
<?php echo $data['price']; ?>
</p>

</div>

</div>

<hr>

<h3>Package Includes</h3>

<ul>
<li>Hotel Accommodation</li>
<li>Airport Transfer</li>
<li>Breakfast & Dinner</li>
<li>Sightseeing Tour</li>
<li>Professional Guide</li>
</ul>

<hr>

<h3>Top Attractions</h3>

<ul>
<li>Famous Tourist Spots</li>
<li>Local Culture Experience</li>
<li>Shopping Areas</li>
<li>Adventure Activities</li>
</ul>

<a href="destinations.php" class="btn btn-primary mt-3">
Back To Destinations
</a>

</div>

<footer>

<p>
© 2026 Travel Agency Management System. All Rights Reserved.
</p>

</footer>

</body>
</html>
</body>
</html>