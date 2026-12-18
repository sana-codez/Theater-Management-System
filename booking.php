<?php

session_start();

include "config/db.php";

if(!isset($_SESSION['user_id'])){

echo "Login required";
exit;

}

if(empty($_POST['seats'])){

echo "Select at least one seat";
exit;

}

$user_id=$_SESSION['user_id'];

$movie_id=$_POST['movie_id'];
$theater_id=$_POST['theater_id'];
$show_date=$_POST['show_date'];
$show_time=$_POST['show_time'];

$booking_date=date("Y-m-d H:i:s");

$conn->query("

INSERT INTO bookings

(user_id,movie_id,theater_id,show_date,show_time,booking_date)

VALUES

('$user_id','$movie_id','$theater_id','$show_date','$show_time','$booking_date')

");

$booking_id=$conn->insert_id;

foreach($_POST['seats'] as $seat){

$conn->query("

INSERT INTO booking_details

(booking_id,seat_number)

VALUES

('$booking_id','$seat')

");

}

header("Location: booking_history.php");

exit;

?>