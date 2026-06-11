

<?php

$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "TRAVELAGENCY";

$conn = mysqli_connect(
    $servername,
    $username,
    $password,
    $database
);

if(!$conn)
{
    die("Connection Failed : "
    . mysqli_connect_error());
}
echo("connected sucessfully")

?>
</body>
</html>