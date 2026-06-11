<?php
$search = isset($_GET['search']) ? strtolower(trim($_GET['search'])) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Destinations</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{font-family:Arial,sans-serif;}
.navbar{background:#0d6efd;}
.navbar-brand,.nav-link{color:white !important;}
.banner{
height:350px;
background:linear-gradient(rgba(209,41,41,.5),rgba(0,0,0,.5)),
url('https://images.unsplash.com/photo-1502920917128-1aa500764cbd');
background-size:cover;
background-position:center;
display:flex;
justify-content:center;
align-items:center;
color:white;
text-align:center;
}
.search-box{margin-top:-30px;}
.destination-card img{height:250px;object-fit:cover;}
.destination-card:hover{transform:translateY(-8px);transition:.3s;}
.section-title{text-align:center;font-weight:bold;margin-bottom:40px;}
footer{background:#212529;color:white;text-align:center;padding:20px;margin-top:50px;}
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
<h1 class="display-4">Top Destinations</h1>
<p>Discover Amazing Places Around The World</p>
</div>
</section>

<div class="container search-box">
<div class="card shadow p-4">
<form method="GET">
<div class="row">
<div class="col-md-10">
<input type="text" name="search" class="form-control"
placeholder="Search Destination"
value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
</div>
<div class="col-md-2">
<button type="submit" class="btn btn-primary w-100">Search</button>
</div>
</div>
</form>
</div>
</div>

<section class="container py-5">
<h2 class="section-title">Popular Destinations</h2>
<div class="row g-4">

<?php
$destinations = [
["Paris","France","The city of romance, culture, and iconic landmarks.","https://images.unsplash.com/photo-1431274172761-fca41d930114",1],
["Dubai","UAE","Luxury shopping, skyscrapers, and desert adventures.","https://images.unsplash.com/photo-1512453979798-5ea266f8880c",2],
["Maldives","Maldives","Crystal-clear waters and luxury island resorts.","https://images.unsplash.com/photo-1573843981267-be1999ff37cd",3],
["Switzerland","Switzerland","Beautiful mountains, lakes, and snowy landscapes.","https://images.unsplash.com/photo-1506744038136-46273834b3fb",4],
["Singapore","Singapore","Modern city attractions and world-class entertainment.","https://images.unsplash.com/photo-1525625293386-3f8f99389edd",5],
["Bali","Indonesia","Tropical paradise with beaches and temples.","https://images.unsplash.com/photo-1537996194471-e657df975ab4",6]
];

foreach($destinations as $d){
if($search=='' || strpos(strtolower($d[0]),$search)!==false){
?>
<div class="col-md-4">
<div class="card destination-card shadow">
<img src="<?php echo $d[3]; ?>" class="card-img-top">
<div class="card-body">
<h4><?php echo $d[0]; ?></h4>
<p>Country: <?php echo $d[1]; ?></p>
<p><?php echo $d[2]; ?></p>
<a href="destination-details.php?id=<?php echo $d[4]; ?>" class="btn btn-primary">View Details</a>
</div>
</div>
</div>
<?php }} ?>

</div>
</section>

<footer>
<p>© 2026 Travel Agency Management System. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
