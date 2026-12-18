<?php
include "config/db.php";
include "includes/header.php";
?>

<div class="container">

<?php

$result=$conn->query("SELECT * FROM movies");

while($row=$result->fetch_assoc()){

?>

<div class="movie-card">

<img src="images/<?php echo $row['poster']; ?>" class="movie-img">

<div class="movie-info">

<h3><?php echo $row['title']; ?></h3>

<p><?php echo $row['genre']; ?></p>

<a class="btn"
href="movie_details.php?id=<?php echo $row['id']; ?>">
View Details
</a>

</div>

</div>

<?php } ?>

</div>

<?php include "includes/footer.php"; ?>