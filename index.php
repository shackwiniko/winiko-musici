<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Winiko Music</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Winiko Music</h1>

<input type="text" id="search" placeholder="Search songs...">

<div class="songs">

<?php

$sql="SELECT * FROM songs ORDER BY id DESC";
$result=$conn->query($sql);

while($row=$result->fetch_assoc()){

?>

<div class="song">

<a href="song.php?id=<?php echo $row['id']; ?>">

<img src="thumbnails/<?php echo $row['thumbnail']; ?>">

<h3><?php echo $row['title']; ?></h3>

</a>

<p><?php echo $row['artist']; ?></p>

</div>

<?php } ?>

</div>

<script src="script.js"></script>

</body>
</html>