<?php
include "config.php";

$id=$_GET['id'];

$sql="SELECT * FROM songs WHERE id='$id'";
$result=$conn->query($sql);
$row=$result->fetch_assoc();
?>

<h2><?php echo $row['title']; ?></h2>

<img src="thumbnails/<?php echo $row['thumbnail']; ?>" width="300">

<audio controls>
<source src="songs/<?php echo $row['file']; ?>">
</audio>

<br><br>

<a href="songs/<?php echo $row['file']; ?>" download>Download Song</a>