<?php
include "config.php";

if(isset($_POST['upload'])){

$title=$_POST['title'];
$artist=$_POST['artist'];

$file=$_FILES['music']['name'];
$tmp=$_FILES['music']['tmp_name'];

$thumb=$_FILES['thumb']['name'];
$tmp2=$_FILES['thumb']['tmp_name'];

move_uploaded_file($tmp,"songs/".$file);
move_uploaded_file($tmp2,"thumbnails/".$thumb);

$sql="INSERT INTO songs(title,artist,file,thumbnail)
VALUES('$title','$artist','$file','$thumb')";

$conn->query($sql);

echo "Uploaded";

}
?>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="title" placeholder="Title">

<input type="text" name="artist" placeholder="Artist">

<input type="file" name="music">

<input type="file" name="thumb">

<button name="upload">Upload</button>

</form>