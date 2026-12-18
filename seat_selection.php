<?php

session_start();

include "config/db.php";
include "includes/header.php";

if(
!isset($_GET['movie_id']) ||
!isset($_GET['theater_id']) ||
!isset($_GET['show_date']) ||
!isset($_GET['show_time'])
){
echo "Invalid request";
exit;
}

$movie_id=$_GET['movie_id'];
$theater_id=$_GET['theater_id'];
$show_date=$_GET['show_date'];
$show_time=$_GET['show_time'];

$movie=$conn->query("SELECT * FROM movies WHERE id='$movie_id'")->fetch_assoc();

$theater=$conn->query("SELECT * FROM theaters WHERE id='$theater_id'")->fetch_assoc();

?>

<div class="container" style="text-align:center;">

<h2>Select Seats</h2>

<h3><?php echo $movie['title']; ?></h3>

<p><?php echo $movie['description']; ?></p>

<p>Rating: <?php echo $movie['rating']; ?>/10</p>

<p>Theater: <?php echo $theater['name']; ?></p>

<p>Date: <?php echo $show_date; ?></p>

<p>Time: <?php echo $show_time; ?></p>


<form method="POST" action="booking.php">

<input type="hidden" name="movie_id" value="<?php echo $movie_id; ?>">

<input type="hidden" name="theater_id" value="<?php echo $theater_id; ?>">

<input type="hidden" name="show_date" value="<?php echo $show_date; ?>">

<input type="hidden" name="show_time" value="<?php echo $show_time; ?>">


<div style="display:inline-block;">


<?php

$rows=['A','B','C','D','E'];

foreach($rows as $row){

for($i=1;$i<=10;$i++){

$seat=$row.$i;

echo "

<label style='
display:inline-block;
margin:6px;
padding:10px;
background:#eee;
border-radius:6px;
cursor:pointer;
'>

<input
type='checkbox'
name='seats[]'
value='$seat'
style='margin-right:4px;'>

$seat

</label>

";

}

echo "<br>";

}

?>


</div>

<br><br>

<button class="btn">

Book Now

</button>

</form>

</div>

<?php include "includes/footer.php"; ?>