<?php

session_start();

include "config/db.php";
include "includes/header.php";

if(!isset($_SESSION['user_id'])){
echo "Login required";
exit;
}

$user_id=$_SESSION['user_id'];

$query=$conn->query("

SELECT
bookings.booking_id,
movies.title,
movies.description,
movies.rating,
theaters.name AS theater_name,
bookings.show_date,
bookings.show_time

FROM bookings

JOIN movies
ON bookings.movie_id=movies.id

JOIN theaters
ON bookings.theater_id=theaters.id

WHERE bookings.user_id='$user_id'

ORDER BY bookings.booking_id DESC

");

?>

<div class="container">

<h2 style="color:white;">My Bookings</h2>

<?php

if($query->num_rows==0){

echo "<p style='color:white;'>No bookings found</p>";

}

else{

while($row=$query->fetch_assoc()){

echo "<div style='
background:white;
color:black;
padding:20px;
margin:15px 0;
border-radius:10px;
width:350px;
display:inline-block;
vertical-align:top;
'>";

echo "<h3 style='color:black;'>".$row['title']."</h3>";

echo "<p style='color:black;'>".$row['description']."</p>";

echo "<p style='color:black;'>Rating: ".$row['rating']."/10</p>";

echo "<p style='color:black;'>Theater: ".$row['theater_name']."</p>";

echo "<p style='color:black;'>Date: ".$row['show_date']."</p>";

echo "<p style='color:black;'>Time: ".$row['show_time']."</p>";

$booking_id=$row['booking_id'];

$seat_query=$conn->query("

SELECT seat_number

FROM booking_details

WHERE booking_id='$booking_id'

");

echo "<p style='color:black;'>Seats: ";

while($seat=$seat_query->fetch_assoc()){

echo $seat['seat_number']." ";

}

echo "</p>";

echo "</div>";

}

}

?>

</div>

<?php include "includes/footer.php"; ?>