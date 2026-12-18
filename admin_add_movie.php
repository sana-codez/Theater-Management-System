<?php
include "config/db.php";
include "includes/header.php";

if(isset($_POST['add'])){

$title=$_POST['title'];
$genre=$_POST['genre'];
$duration=$_POST['duration'];
$rating=$_POST['rating'];
$description=$_POST['description'];

$poster=$_FILES['poster']['name'];

move_uploaded_file(
$_FILES['poster']['tmp_name'],
"uploads/".$poster
);

$conn->query("INSERT INTO movies
(title,genre,duration,rating,description,poster)
VALUES
('$title','$genre','$duration','$rating','$description','$poster')");

echo "<h3 style='text-align:center;color:lightgreen'>
Movie Added Successfully
</h3>";

}
?>

<form method="POST" enctype="multipart/form-data">

<input name="title" placeholder="Movie Title" required>

<input name="genre" placeholder="Genre" required>

<input name="duration" placeholder="Duration" required>

<input name="rating" placeholder="Rating" required>

<textarea name="description"
placeholder="Description"
required></textarea>

<input type="file" name="poster" required>

<button class="btn" name="add">
Add Movie
</button>

</form>

<?php include "includes/footer.php"; ?>