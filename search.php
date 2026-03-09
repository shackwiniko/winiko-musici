<?php
include "config.php";

$search = $_GET['search'];

$sql = "SELECT * FROM songs 
        WHERE title LIKE '%$search%' 
        OR artist LIKE '%$search%'
        ORDER BY id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Search Result</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Search Results for "<?php echo $search; ?>"</h2>

<div class="songs">

<?php
if($result->num_rows > 0){

while($row = $result->fetch_assoc()){
?>

<div class="song">

<a href="song.php?id=<?php echo $row['id']; ?>">

<img src="thumbnails/<?php echo $row['thumbnail']; ?>" width="200">

<h3><?php echo $row['title']; ?></h3>

</a>

<p><?php echo $row['artist']; ?></p>

</div>

<?php
}

}else{

echo "<p>No song found</p>";

}
?>

</div>

</body>
</html>