<?php
include "config/db.php";
include "includes/header.php";

if(!isset($_GET['id'])){
echo "Movie not found";
exit;
}

$movie_id = $_GET['id'];

$result = $conn->query("
SELECT * FROM movies
WHERE id='$movie_id'
");

$movie = $result->fetch_assoc();
?>

<div class="container">

<h2><?php echo $movie['title']; ?></h2>

<img
src="images/<?php echo $movie['poster']; ?>"
style="height:400px;border-radius:10px;">

<p><?php echo $movie['genre']; ?></p>

<br>

<form method="GET" action="seat_selection.php">

<input
type="hidden"
name="movie_id"
value="<?php echo $movie_id; ?>">

<label>Select Theater</label>

<br>

<select name="theater_id" required>

<option value="">Choose Theater</option>

<?php

$theaters = $conn->query("
SELECT * FROM theaters
");

while($theater = $theaters->fetch_assoc()){

echo "<option value='".$theater['id']."'>".$theater['name']." - ".$theater['location']."</option>";

}

?>

</select>

<br><br>

<label>Select Date</label>

<br>

<input
type="date"
name="show_date"
required>

<br><br>

<label>Select Time</label>

<br>

<input
type="time"
name="show_time"
required>

<br><br>

<button class="btn">

Select Seats

</button>

</form>

</div>

<?php include "includes/footer.php"; ?>